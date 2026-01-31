<?php

class ReturnDAO {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }

    // ================= CUSTOMER RETURNS =================
    public function showCustomerReturnForm() {
        $this->requireAttendantAccess();
        
        // Get recent sales for dropdown
        $sales = $this->inventoryService->getRecentSales(50);
        
        // If a sale is selected, get its items
        $selectedSaleId = $_GET['sale_id'] ?? null;
        $saleItems = [];
        if ($selectedSaleId) {
            $saleDetails = $this->inventoryService->getSaleWithItems($selectedSaleId);
            if ($saleDetails) {
                $saleItems = $saleDetails['items'];
            }
        }

        include 'views/inventory/customer_return.php';
    }

    public function getRecentCustomerReturns($limit = 50) {
        $stmt = $this->db->prepare("
            SELECT 
                r.return_id,
                r.sale_id,
                p.name AS product_name,  -- ✅ Changed from base_name to name
                r.quantity_returned,
                r.reason,
                u.username AS returned_by,
                r.returned_at
            FROM returns r
            JOIN products p ON r.product_id = p.product_id
            JOIN users u ON r.returned_by = u.user_id
            ORDER BY r.returned_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getRecentSupplierReturns($limit = 50) {
        $stmt = $this->db->prepare("
            SELECT 
                sr.id,
                p.name AS product_name,  -- ✅ Changed from base_name to name
                sr.quantity_returned,
                sr.reason,
                u.username AS processed_by,
                sr.processed_at
            FROM supplier_returns sr
            JOIN products p ON sr.product_id = p.product_id
            JOIN users u ON sr.processed_by = u.user_id
            ORDER BY sr.processed_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    // ================= SUPPLIER RETURNS =================
    public function processSupplierReturn($productId, $quantity, $reason, $processedBy) {
        try {
            $this->db->beginTransaction();

            // Check stock availability
            $stockStmt = $this->db->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
            $stockStmt->execute([$productId]);
            $product = $stockStmt->fetch();

            if (!$product || $product['stock_quantity'] < $quantity) {
                throw new Exception("Insufficient stock to return to supplier.");
            }

            // Reduce stock
            $updateStmt = $this->db->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity - ?
                WHERE product_id = ?
            ");
            $updateStmt->execute([$quantity, $productId]);

            // Log supplier return
            $returnStmt = $this->db->prepare("
                INSERT INTO supplier_returns (product_id, quantity_returned, reason, processed_by)
                VALUES (?, ?, ?, ?)
            ");
            $returnStmt->execute([$productId, $quantity, $reason, $processedBy]);

            $this->db->commit();
            return ['success' => true, 'message' => "Supplier return processed successfully."];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Supplier return failed: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // ✅ ADD THIS METHOD
    public function processCustomerReturn($saleId, $productId, $quantity, $reason, $returnedBy) {
        try {
            $this->db->beginTransaction();

            // Verify the sale item exists
            $stmt = $this->db->prepare("
                SELECT quantity 
                FROM sale_items 
                WHERE sale_id = ? AND product_id = ?
            ");
            $stmt->execute([$saleId, $productId]);
            $saleItem = $stmt->fetch();

            if (!$saleItem) {
                throw new Exception("Sale item not found.");
            }

            // Check if return quantity exceeds original sale
            if ($quantity > $saleItem['quantity']) {
                throw new Exception("Cannot return more than originally sold.");
            }

            // Restore stock
            $stockStmt = $this->db->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity + ?
                WHERE product_id = ?
            ");
            $stockStmt->execute([$quantity, $productId]);

            // Log return
            $returnStmt = $this->db->prepare("
                INSERT INTO returns (sale_id, product_id, quantity_returned, reason, returned_by)
                VALUES (?, ?, ?, ?, ?)
            ");
            $returnStmt->execute([$saleId, $productId, $quantity, $reason, $returnedBy]);

            $this->db->commit();
            return ['success' => true, 'message' => "Customer return processed successfully."];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Customer return failed: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // ... your other methods (getRecentCustomerReturns, processSupplierReturn, etc.)
}