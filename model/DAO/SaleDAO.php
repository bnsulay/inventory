<?php

class SaleDAO {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }

    public function recordSale($items, $customerName, $customerType, $soldBy, $totalAmount, $amountPaid, $paymentStatus) {
        try {
            $this->db->beginTransaction();

            // ✅ INSERT only the columns you're providing values for
            $stmt = $this->db->prepare("
                INSERT INTO sales_headers 
                (sold_by, customer_name, customer_type, total_amount, amount_paid, payment_status)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$soldBy, $customerName, $customerType, $totalAmount, $amountPaid, $paymentStatus]);
            $saleId = $this->db->lastInsertId();

            foreach ($items as $item) {
                // Insert sale item
                $itemStmt = $this->db->prepare("
                    INSERT INTO sale_items (sale_id, product_id, quantity, unit_price)
                    VALUES (?, ?, ?, ?)
                ");
                $itemStmt->execute([$saleId, $item['product_id'], $item['quantity'], $item['unit_price']]);

                // Reduce stock
                $stockStmt = $this->db->prepare("
                    UPDATE products SET stock_quantity = stock_quantity - ?
                    WHERE product_id = ?
                ");
                $stockStmt->execute([$item['quantity'], $item['product_id']]);
            }

            $this->db->commit();
            return ['success' => true, 'sale_id' => $saleId];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Sale failed: " . $e->getMessage());
            return ['success' => false, 'message' => "Sale failed: " . $e->getMessage()];
        }
    }

    public function getRecentSales($limit = 50) {
        $stmt = $this->db->prepare("
            SELECT 
                sh.sale_id,
                sh.customer_name,
                sh.total_amount,
                sh.payment_status,
                sh.sold_at,
                u.username AS sold_by,
                GROUP_CONCAT(p.base_name SEPARATOR ', ') AS product_names
            FROM sales_headers sh
            JOIN users u ON sh.sold_by = u.user_id
            JOIN sale_items si ON sh.sale_id = si.sale_id
            JOIN products p ON si.product_id = p.product_id
            GROUP BY sh.sale_id
            ORDER BY sh.sold_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    

    public function getSaleWithItems($saleId) {
        // Get header
        $headerStmt = $this->db->prepare("
            SELECT sh.*, u.username AS sold_by_name
            FROM sales_headers sh
            JOIN users u ON sh.sold_by = u.user_id
            WHERE sh.sale_id = ?
        ");
        $headerStmt->execute([$saleId]);
        $header = $headerStmt->fetch();
        if (!$header) return null;
        $itemsStmt = $this->db->prepare("
        SELECT 
            si.*,
            p.name AS product_name,
            p.expiry_date
        FROM sale_items si
        JOIN products p ON si.product_id = p.product_id
        WHERE si.sale_id = ?
        ");
        $itemsStmt->execute([$saleId]);
        $header['items'] = $itemsStmt->fetchAll();

        return $header;
    }



public function getRecentSalesWithProducts($limit = 100) {
    $stmt = $this->db->prepare("
        SELECT 
            sh.sale_id,
            sh.customer_name,
            sh.total_amount,
            sh.payment_status,
            sh.sold_at,
            u.username AS sold_by,
            GROUP_CONCAT(p.name ORDER BY p.name SEPARATOR ', ') AS product_names
        FROM sales_headers sh
        JOIN sale_items si ON sh.sale_id = si.sale_id
        JOIN products p ON si.product_id = p.product_id
        JOIN users u ON sh.sold_by = u.user_id
        GROUP BY sh.sale_id, sh.customer_name, sh.total_amount, sh.payment_status, sh.sold_at, u.username
        ORDER BY sh.sold_at DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function searchSales($filters = [], $limit = 100) {
    $sql = "
        SELECT 
            sh.sale_id,
            sh.customer_name,
            sh.total_amount,
            sh.payment_status,
            sh.sold_at,
            u.username AS sold_by,
            GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names
        FROM sales_headers sh
        JOIN users u ON sh.sold_by = u.user_id
        JOIN sale_items si ON sh.sale_id = si.sale_id
        JOIN products p ON si.product_id = p.product_id
        WHERE 1=1
    ";
    
    $params = [];
    
    // Apply filters
    if (!empty($filters['sale_id'])) {
        $sql .= " AND sh.sale_id = ?";
        $params[] = $filters['sale_id'];
    }
    if (!empty($filters['customer_name'])) {
        $sql .= " AND sh.customer_name LIKE ?";
        $params[] = "%{$filters['customer_name']}%";
    }
    if (!empty($filters['product_name'])) {
        $sql .= " AND p.base_name LIKE ?";
        $params[] = "%{$filters['product_name']}%";
    }
    if (!empty($filters['cashier'])) {
        $sql .= " AND u.username LIKE ?";
        $params[] = "%{$filters['cashier']}%";
    }
    
    $sql .= " GROUP BY sh.sale_id ORDER BY sh.sold_at DESC LIMIT ?";
    $params[] = $limit;
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
public function getCompleteSales($limit = 100) {
    $stmt = $this->db->prepare("
        SELECT 
            sh.sale_id,
            sh.customer_name,
            sh.total_amount,
            sh.amount_paid,
            sh.balance,
            sh.payment_status,
            sh.sold_at,
            sh.sold_by,
            u.username AS cashier_name,
            GROUP_CONCAT(p.name SEPARATOR ', ') AS products
        FROM sales_headers sh
        JOIN users u ON sh.sold_by = u.user_id
        JOIN sale_items si ON sh.sale_id = si.sale_id
        JOIN products p ON si.product_id = p.product_id
        GROUP BY sh.sale_id
        ORDER BY sh.sold_at DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}
public function getSalesByUser($userId, $limit = 100) {
    $stmt = $this->db->prepare("
        SELECT 
            sh.sale_id,
            sh.customer_name,
            sh.total_amount,
            sh.amount_paid,
            sh.balance,
            sh.payment_status,
            sh.sold_at,
            u.username AS cashier_name,
            GROUP_CONCAT(p.base_name SEPARATOR ', ') AS products
        FROM sales_headers sh
        JOIN users u ON sh.sold_by = u.user_id
        JOIN sale_items si ON sh.sale_id = si.sale_id
        JOIN products p ON si.product_id = p.product_id
        WHERE sh.sold_by = ?
        GROUP BY sh.sale_id
        ORDER BY sh.sold_at DESC
        LIMIT ?
    ");
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll();
}
}