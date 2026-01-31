<?php 
$pageTitle = "Customer Return";
include 'views/partials/header.php'; 
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">↩️ Customer Return</h1>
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
        <div class="card-header bg-warning text-white">
            <h2 class="h5 mb-0">Process Customer Return</h2>
        </div>
        <div class="card-body">
            <!-- SALE SELECTION -->
            <div class="mb-4">
                <label class="form-label fw-bold">Select Sale</label>
                <select class="form-select" onchange="window.location.href='index.php?controller=Inventory&action=showCustomerReturnForm&sale_id=' + this.value">
                    <option value="">-- Choose a sale to return items from --</option>
                    <?php foreach ($sales as $sale): ?>
                        <option value="<?= $sale['sale_id'] ?>" 
                                <?= (isset($_GET['sale_id']) && $_GET['sale_id'] == $sale['sale_id']) ? 'selected' : '' ?>>
                            #<?= $sale['sale_id'] ?> - <?= htmlspecialchars($sale['customer_name']) ?> 
                            (₦<?= number_format($sale['total_amount'], 2) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Select a sale to see its items and process a return.</small>
            </div>

            <!-- RETURN FORM (only shown when sale is selected) -->
            <?php if (!empty($_GET['sale_id'])): ?>
                <?php
                $selectedSaleId = (int)$_GET['sale_id'];
                $inventoryService = new InventoryService();
                $saleDetails = $inventoryService->getSaleWithItems($selectedSaleId);
                $saleItems = $saleDetails['items'] ?? [];
                ?>

                <?php if (!empty($saleItems)): ?>
                    <form action="index.php?controller=Inventory&action=processCustomerReturn" method="POST" class="row g-3">
                        <input type="hidden" name="sale_id" value="<?= htmlspecialchars($selectedSaleId) ?>">

                        <!-- Product Selection -->
                        <div class="col-md-6">
                            <label class="form-label">Product to Return</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Select product from this sale --</option>
                                <?php foreach ($saleItems as $item): ?>
                                    <option value="<?= $item['product_id'] ?>">
                                        <?= htmlspecialchars($item['product_name']) ?> 
                                        (Sold: <?= $item['quantity'] ?> units @ ₦<?= number_format($item['unit_price'], 2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Quantity to Return -->
                        <div class="col-md-4">
                            <label class="form-label">Quantity to Return</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                            <small class="text-muted">Enter quantity to return (max per item shown above).</small>
                        </div>

                        <!-- Reason -->
                        <div class="col-md-8">
                            <label class="form-label">Reason for Return</label>
                            <textarea name="reason" class="form-control" rows="2" placeholder="e.g., Defective, Wrong item, Changed mind" required></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-undo me-1"></i> Process Return
                            </button>
                            <a href="index.php?controller=Inventory&action=showCustomerReturnForm" class="btn btn-secondary ms-2">
                                Clear Selection
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        No items found for this sale. Please select another sale.
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Select a sale from the dropdown above to begin processing a return.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>