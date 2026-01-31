<?php include 'views/partials/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">📦 Stock & Expiry Report</h1>
        <a href="index.php?controller=Admin&action=viewReports" class="btn btn-outline-secondary">← Back</a>
    </div>

    <div class="row">
        <!-- Low Stock -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-white">
                    <h2 class="h5 mb-0">⚠️ Low Stock Items (<?= count($lowStock) ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($lowStock)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Stock</th>
                                        <th>Threshold</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($lowStock as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td><strong><?= $item['stock_quantity'] ?></strong></td>
                                        <td><?= $item['low_stock_threshold'] ?></td>
                                        <td>₦<?= number_format($item['retail_price'] * $item['stock_quantity'], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">All stock levels are healthy!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Expiring Soon -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h2 class="h5 mb-0">⏰ Expiring Soon (<?= count($expiringSoon) ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($expiringSoon)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Stock</th>
                                        <th>Expiry Date</th>
                                        <th>Days Left</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($expiringSoon as $item): ?>
                                    <?php 
                                    $expiry = new DateTime($item['expiry_date']);
                                    $now = new DateTime();
                                    $diff = $now->diff($expiry);
                                    $daysLeft = $diff->days;
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td><?= $item['stock_quantity'] ?></td>
                                        <td><?= $item['expiry_date'] ?></td>
                                        <td>
                                            <span class="badge <?= $daysLeft <= 7 ? 'bg-danger' : 'bg-warning' ?> text-white">
                                                <?= $daysLeft ?> days
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No products expiring in the next 30 days.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Expired Products -->
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h2 class="h5 mb-0">❌ Expired Products (<?= count($expired) ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($expired)): ?>
                        <div class="alert alert-danger">
                            <strong>Warning:</strong> These products are expired and should not be sold!
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Stock</th>
                                        <th>Expired Since</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($expired as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td><?= $item['stock_quantity'] ?></td>
                                        <td><?= $item['expiry_date'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No expired products found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>