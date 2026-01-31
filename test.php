<?php
// Define ROOT_PATH before including init.php
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);

require_once 'init.php';

// Get all products
$db = DB::getInstance()->getConnection();
$stmt = $db->query("
    SELECT 
        product_id AS id,
        name AS name, 
        stock_quantity,
        low_stock_threshold,
        (stock_quantity <= low_stock_threshold) AS is_low_stock
    FROM products 
    ORDER BY product_id
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>All Products with Low Stock Flag</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Name</th><th>Stock</th><th>Low Threshold</th><th>Is Low?</th></tr>";

foreach ($products as $p) {
    echo "<tr>";
    echo "<td>{$p['id']}</td>";
    echo "<td>" . htmlspecialchars($p['name']) . "</td>";
    echo "<td>{$p['stock_quantity']}</td>";
    echo "<td>{$p['low_stock_threshold']}</td>";
    echo "<td>" . ($p['is_low_stock'] ? '✅ YES' : '❌ NO') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Now test your service method
$inventoryService = new InventoryService();
$lowStock = $inventoryService->getLowStockProducts();

echo "<h2>Products from getLowStockProducts()</h2>";
if (empty($lowStock)) {
    echo "<p>❌ No products returned!</p>";
    
    // 🔍 DEBUG: Check what your service method is actually querying
    echo "<h3>Debug: What does the service query look like?</h3>";
    $debugDb = DB::getInstance()->getConnection();
    $debugStmt = $debugDb->query("
        SELECT 
            product_id AS id,
            name AS name,
            stock_quantity,
            low_stock_threshold
        FROM products 
        WHERE stock_quantity <= low_stock_threshold
    ");
    $debugResults = $debugStmt->fetchAll();
    if (empty($debugResults)) {
        echo "<p>🔍 The SQL query itself returns no results. Check your data!</p>";
    } else {
        echo "<p>🔍 Query returns " . count($debugResults) . " rows, but service doesn't.</p>";
    }
} else {
    echo "<p>✅ Found " . count($lowStock) . " low stock products:</p>";
    foreach ($lowStock as $p) {
        echo "- " . htmlspecialchars($p['name']) . " (Stock: {$p['stock_quantity']}, Threshold: {$p['low_stock_threshold']})<br>";
    }
}