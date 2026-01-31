<?php include 'views/partials/header.php'; ?>
<div class="container mt-4">
    <h2>✏️ Edit Product</h2>
    
    <form method="POST" action="index.php?controller=Admin&action=updateProduct">
         <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
        
        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Retail Price (₦)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Wholesale Price (₦) <small class="text-muted">(optional)</small></label>
            <input type="number" step="0.01" name="wholesale_price" class="form-control" value="<?= $product['wholesale_price'] ?>">
        </div>
        <div class="mb-3">
            <label>Min Qty for Wholesale</label>
            <input type="number" name="wholesale_min_qty" class="form-control" value="<?= $product['wholesale_min_qty'] ?>">
        </div>
        <div class="mb-3">
            <label>Current Stock</label>
            <input type="number" name="stock_quantity" class="form-control" value="<?= $product['stock_quantity'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Low Stock Alert Threshold</label>
            <input type="number" name="low_threshold" class="form-control" value="<?= $product['low_stock_threshold'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" class="form-control" value="<?= htmlspecialchars($product['expiry_date'] ?? '') ?>">
            <small class="text-muted">Leave blank if no expiry date</small>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="index.php?controller=Admin&action=manageInventory" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'views/partials/footer.php'; ?>