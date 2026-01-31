<?php

class InventoryService {
    private $productDAO;
    private $saleDAO;
    private $auditLogDAO;

    public function __construct() {
        $this->productDAO = new ProductDAO();
        $this->saleDAO = new SaleDAO();
        $this->auditLogDAO = new AuditLogDAO();
    }

    // ... (keep all your existing product methods: addNewProduct, getAllProducts, etc.)

    // ================= SALES METHODS =================
        public function getAllProducts() {
            return $this->productDAO->getAllProducts();
        }
    public function processSale($items, $customerName, $customerType, $soldBy, $totalAmount, $amountPaid, $paymentStatus) {
        // Validate each item
        foreach ($items as &$item) {
            // Ensure required fields exist
            if (!isset($item['product_id']) || !isset($item['quantity']) || !isset($item['unit_price'])) {
                return ['success' => false, 'message' => "Invalid cart item: missing data."];
            }

            $productId = (int)$item['product_id'];
            $quantity = (int)$item['quantity'];
            $unitPrice = (float)$item['unit_price'];

            if ($productId <= 0 || $quantity <= 0 || $unitPrice <= 0) {
                return ['success' => false, 'message' => "Invalid product, quantity, or price."];
            }

            // Fetch product to validate existence and stock
            $product = $this->productDAO->getProductById($productId);
            if (!$product) {
                return ['success' => false, 'message' => "Product ID {$productId} not found."];
            }

            // ✅ CRITICAL: Use the unit_price FROM THE CART (not re-calculated)
            // Why? Because wholesale logic was already applied in JavaScript
            $item['unit_price'] = $unitPrice;

            // Check expiry
            if (!empty($product['expiry_date'])) {
                if (new DateTime($product['expiry_date']) < new DateTime()) {
                    return ['success' => false, 'message' => "Product '{$product['name']}' is expired."];
                }
            }

            // Check stock
            if ($product['stock_quantity'] < $quantity) {
                return ['success' => false, 'message' => "Insufficient stock for '{$product['name']}'. Only {$product['stock_quantity']} available."];
            }
        }

        // Record sale
        $result = $this->saleDAO->recordSale($items, $customerName, $customerType, $soldBy, $totalAmount, $amountPaid, $paymentStatus);
        
        if ($result['success']) {
            $username = $_SESSION['username'] ?? 'system';
            $desc = "Sale ID {$result['sale_id']}: {$customerName}, ₦" . number_format($totalAmount, 2);
            $this->auditLogDAO->logAction($soldBy, $username, 'sale_recorded', $desc);
            return ['success' => true, 'message' => "Sale recorded successfully!", 'sale_id' => $result['sale_id']];
        }
        return $result;
    }

    public function getRecentSales($limit = 50) {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT 
                sh.sale_id,
                sh.customer_name,
                sh.total_amount,
                sh.amount_paid,
                sh.balance,                -- ✅ ADD THIS
                sh.payment_status,
                sh.sold_at,
                u.username AS sold_by
            FROM sales_headers sh
            JOIN users u ON sh.sold_by = u.user_id
            ORDER BY sh.sold_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getSaleWithItems($saleId) {
        return $this->saleDAO->getSaleWithItems($saleId);
    }

    // ... (keep your existing product methods below)
    
        public function addNewProduct($name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate = null) {
        
        if (empty($name) || !is_numeric($price) || $price <= 0 || $stock < 0 || $lowThreshold < 0 || $highThreshold <= $lowThreshold) {
                return ['success' => false, 'message' => "Invalid product data. High threshold must be > Low threshold."];
            }
            if ($wholesalePrice !== null && (!is_numeric($wholesalePrice) || $wholesalePrice <= 0)) {
                return ['success' => false, 'message' => "Invalid wholesale price."];
            }
            if ($wholesaleMinQty !== null && (!is_numeric($wholesaleMinQty) || $wholesaleMinQty <= 0)) {
                return ['success' => false, 'message' => "Invalid wholesale min quantity."];
            }
            
            $success = $this->productDAO->createProduct($name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate);
            if ($success) {
                $userId = $_SESSION['user_id'] ?? 0;
                $username = $_SESSION['username'] ?? 'system';
                $this->auditLogDAO->logAction($userId, $username, 'product_added', "Added product: $name");
                return ['success' => true, 'message' => "Product '$name' added successfully."];
            }
            return ['success' => false, 'message' => "Failed to add product."];
        }

      

        // ================= RETURNS METHODS =================
    public function processCustomerReturn($saleId, $productId, $quantity, $reason, $returnedBy) {
        // Validate inputs
        if ($quantity <= 0 || empty($reason)) {
            return ['success' => false, 'message' => "Invalid return data."];
        }

        $returnDAO = new ReturnDAO();
        $result = $returnDAO->processCustomerReturn($saleId, $productId, $quantity, $reason, $returnedBy);
        
        if ($result['success']) {
            $username = $_SESSION['username'] ?? 'system';
            $desc = "Customer return: Sale ID {$saleId}, Product ID {$productId}, Qty {$quantity}";
            $this->auditLogDAO->logAction($returnedBy, $username, 'customer_return', $desc);
        }
        return $result;
    }

    public function processSupplierReturn($productId, $quantity, $reason, $processedBy) {
        if ($quantity <= 0 || empty($reason)) {
            return ['success' => false, 'message' => "Invalid return data."];
        }

        $returnDAO = new ReturnDAO();
        $result = $returnDAO->processSupplierReturn($productId, $quantity, $reason, $processedBy);
        
        if ($result['success']) {
            $username = $_SESSION['username'] ?? 'system';
            $desc = "Supplier return: Product ID {$productId}, Qty {$quantity}, Reason: {$reason}";
            $this->auditLogDAO->logAction($processedBy, $username, 'supplier_return', $desc);
        }
        return $result;
    }

    public function getRecentCustomerReturns($limit = 50) {
        $returnDAO = new ReturnDAO();
        return $returnDAO->getRecentCustomerReturns($limit);
    }

    public function getRecentSupplierReturns($limit = 50) {
        $returnDAO = new ReturnDAO();
        return $returnDAO->getRecentSupplierReturns($limit);
    }

    

    public function getExpiringSoonProducts($days = 30) {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT 
                product_id,
                name AS name,
                stock_quantity,
                expiry_date
            FROM products 
            WHERE expiry_date IS NOT NULL 
              AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            ORDER BY expiry_date ASC
        ");
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    }

    // ... existing code ...

public function getSingleProduct($id) {
    return $this->productDAO->getProductById($id);
}

public function updateProductDetails($id, $name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate = null) {
    // Validation
    if (empty($name) || !is_numeric($price) || $price <= 0 || $stock < 0 || $lowThreshold < 0 || $highThreshold <= $lowThreshold) {
        return ['success' => false, 'message' => "Invalid product data."];
    }

    $existing = $this->getSingleProduct($id);
    if (!$existing) {
        return ['success' => false, 'message' => "Product not found."];
    }

    $success = $this->productDAO->updateProduct($id, $name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate);
    
    if ($success) {
        $userId = $_SESSION['user_id'] ?? 0;
        $username = $_SESSION['username'] ?? 'system';
        $this->auditLogDAO->logAction($userId, $username, 'product_updated', "Updated product ID $id: $name");
        return ['success' => true, 'message' => "Product '$name' updated successfully."];
    }
    return ['success' => false, 'message' => "Update failed."];
}

public function deleteProduct($id) {
    $product = $this->getSingleProduct($id);
    if (!$product) {
        return ['success' => false, 'message' => "Product not found."];
    }

    

    $success = $this->productDAO->deleteProduct($id);
        if ($success) {
            $userId = $_SESSION['user_id'] ?? 0;
            $username = $_SESSION['username'] ?? 'system';
            $this->auditLogDAO->logAction($userId, $username, 'product_deleted', "Deleted product ID $id: {$product['name']}");
            return ['success' => true, 'message' => "Product '{$product['name']}' deleted successfully."];
        }
        return ['success' => false, 'message' => "Delete failed."];
    }

        // ================= REPORTING METHODS =================
    
    /**
     * Get sales summary for a given period
     */
    public function getSalesSummary($period = 'today') {
        $db = DB::getInstance()->getConnection();
        
        $dateClause = "";
        switch ($period) {
            case 'today':
                $dateClause = "DATE(sold_at) = CURDATE()";
                break;
            case 'week':
                $dateClause = "sold_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                break;
            case 'month':
                $dateClause = "sold_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                break;
            default:
                $dateClause = "1=1";
        }

        $stmt = $db->prepare("
            SELECT 
                COUNT(*) as total_sales,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as avg_ticket,
                SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                SUM(CASE WHEN payment_status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                SUM(CASE WHEN payment_status = 'unpaid' THEN 1 ELSE 0 END) as unpaid_count
            FROM sales_headers
            WHERE $dateClause
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get detailed sales list for a period
     */
    public function getSalesList($period = 'today') {
        $db = DB::getInstance()->getConnection();
        
        $dateClause = "";
        switch ($period) {
            case 'today':
                $dateClause = "DATE(sold_at) = CURDATE()";
                break;
            case 'week':
                $dateClause = "sold_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                break;
            case 'month':
                $dateClause = "sold_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                break;
            default:
                $dateClause = "1=1";
        }

        $stmt = $db->prepare("
            SELECT 
                sh.sale_id,
                sh.customer_name,
                sh.total_amount,
                sh.payment_status,
                sh.sold_at,
                u.username AS cashier
            FROM sales_headers sh
            JOIN users u ON sh.sold_by = u.user_id
            WHERE $dateClause
            ORDER BY sh.sold_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    
    public function getExpiredProducts() {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT 
                product_id AS id,
                name AS name,
                stock_quantity,
                expiry_date,
                retail_price AS retail_price
            FROM products 
            WHERE expiry_date IS NOT NULL 
              AND expiry_date < CURDATE()
            ORDER BY expiry_date ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get returns summary
     */
    public function getReturnsSummary() {
        $db = DB::getInstance()->getConnection();
        
        // Customer returns
        $customerStmt = $db->query("SELECT COUNT(*) as count, SUM(quantity_returned) as qty FROM returns");
        $customer = $customerStmt->fetch(PDO::FETCH_ASSOC);
        
        // Supplier returns
        $supplierStmt = $db->query("SELECT COUNT(*) as count, SUM(quantity_returned) as qty FROM supplier_returns");
        $supplier = $supplierStmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'customer_returns' => $customer['count'] ?? 0,
            'customer_qty' => $customer['qty'] ?? 0,
            'supplier_returns' => $supplier['count'] ?? 0,
            'supplier_qty' => $supplier['qty'] ?? 0
        ];
    }

    public function getLowStockProducts() {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT 
                product_id AS id,
                name AS name,
                retail_price AS retail_price,
                stock_quantity,
                low_stock_threshold,
                high_stock_threshold,
                expiry_date,
                created_at,
                (retail_price * stock_quantity) AS total_value
            FROM products 
            WHERE stock_quantity <= low_stock_threshold
            ORDER BY stock_quantity ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
         try {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->query("..."); // your query
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Low stock query failed: " . $e->getMessage());
        return [];
    }
    }
    public function searchProducts($query) {
        $db = DB::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT 
                product_id AS id,
                base_name AS name,
                price AS retail_price,
                stock_quantity,
                low_stock_threshold,
                high_stock_threshold,
                expiry_date,
                created_at
            FROM products 
            WHERE base_name LIKE ? OR product_id LIKE ?
            ORDER BY stock_quantity ASC
            LIMIT 50
        ");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentSalesWithProducts($limit = 100) {
        $saleDAO = new SaleDAO();
        return $saleDAO->getRecentSalesWithProducts($limit);
    }

    
    // In model/Services/InventoryService.php

public function searchSales($filters = [], $limit = 100) {
    $saleDAO = new SaleDAO();
    return $saleDAO->searchSales($filters, $limit);
}
public function getCompleteSales($limit = 100) {
    $saleDAO = new SaleDAO();
    return $saleDAO->getCompleteSales($limit);
}
public function getSalesByUser($userId, $limit = 100) {
    $saleDAO = new SaleDAO();
    return $saleDAO->getSalesByUser($userId, $limit);
}
    
}