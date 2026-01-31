<?php

class ProductDAO {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }



    public function getLowStockCount() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= low_stock_threshold");
        return (int) $stmt->fetchColumn();
    }

    public function getExpiringSoonCount($days = 30) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM products 
            WHERE expiry_date IS NOT NULL 
              AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ");
        $stmt->execute([$days]);
        return (int) $stmt->fetchColumn();
    }
    

    public function createProduct($name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate = null) {
        if ($wholesalePrice === '') $wholesalePrice = null;
        if ($wholesaleMinQty === '') $wholesaleMinQty = null;
        if ($expiryDate === '') $expiryDate = null;

        $stmt = $this->db->prepare("
            INSERT INTO products 
            (name, retail_price, wholesale_price, wholesale_min_qty, stock_quantity, low_stock_threshold, high_stock_threshold, expiry_date, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate]);
    }
    public function getAllProducts() {
        $stmt = $this->db->query("
            SELECT 
                product_id AS id,
                name,
                retail_price,
                wholesale_price,
                wholesale_min_qty,
                stock_quantity,
                low_stock_threshold,
                high_stock_threshold,
                expiry_date,
                created_at,
                (retail_price * stock_quantity) AS total_value
            FROM products 
            ORDER BY product_id DESC
        ");
        return $stmt->fetchAll();
    }

    public function getProductById($id) {
        $stmt = $this->db->prepare("
            SELECT 
                product_id AS id,
                name,
                retail_price,
                wholesale_price,
                wholesale_min_qty,
                stock_quantity,
                low_stock_threshold,
                high_stock_threshold,
                expiry_date,
                created_at
            FROM products 
            WHERE product_id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateProduct($id, $name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate = null) {
        if ($wholesalePrice === '') $wholesalePrice = null;
        if ($wholesaleMinQty === '') $wholesaleMinQty = null;
        if ($expiryDate === '') $expiryDate = null;

        $stmt = $this->db->prepare("
            UPDATE products 
            SET name = ?, retail_price = ?, wholesale_price = ?, wholesale_min_qty = ?, 
                stock_quantity = ?, low_stock_threshold = ?, high_stock_threshold = ?, expiry_date = ?
            WHERE product_id = ?
        ");
        return $stmt->execute([$name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate, $id]);
    }

    public function deleteProduct($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE product_id = ?");
        return $stmt->execute([$id]);
    }
}