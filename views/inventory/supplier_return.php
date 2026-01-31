<?php 
$pageTitle = "Supplier Return";
include 'views/partials/header.php'; 
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">📦 Supplier Return</h1>
        <a href="index.php?controller=Inventory&action=sellProductForm" class="btn btn-outline-secondary">
            ← Back to Sales
        </a>
    </div>

    <?php if (!empty($_GET['message'])): ?>
        <div class="alert alert-<?= strpos($_GET['message'], 'failed') !== false ? 'danger' : 'success'; ?> alert-dismissible fade show">
            <?= htmlspecialchars(urldecode($_GET['message'])); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white">
            <h2 class="h5 mb-0">Return Items to Supplier</h2>
        </div>
        <div class="card-body">
            <form action="index.php?controller=Inventory&action=processSupplierReturn" method="POST" class="row g-3">
                <!-- Product Selection -->
                <div class="col-md-6">
                    <label class="form-label">Select Product</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Choose a product --</option>
                        <?php foreach ($products as $product): ?>
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <option value="<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['name']) ?> 
                                    (Stock: <?= $product['stock_quantity'] ?>)
                                    <?php if (!empty($product['expiry_date'])): ?>
                                        [Exp: <?= $product['expiry_date'] ?>]
                                    <?php endif; ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Quantity -->
                <div class="col-md-3">
                    <label class="form-label">Quantity to Return</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                </div>

                <!-- Reason -->
                <div class="col-md-9">
                    <label class="form-label">Reason for Return</label>
                    <textarea name="reason" class="form-control" rows="2" 
                              placeholder="e.g., Damaged, Expired, Wrong delivery" required></textarea>
                </div>

                <!-- Submit -->
                <div class="col-12">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-truck-loading me-1"></i> Return to Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>