<?php include 'views/partials/header.php'; ?>
<div class="container mt-4">
    <h2>📈 Reports</h2>
    
    <ul class="nav nav-tabs" id="reportTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="sales-tab" data-bs-toggle="tab" href="#sales">Sales Summary</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="stock-tab" data-bs-toggle="tab" href="#stock">Stock Alerts</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="sales">
            <h4>Sales Summary</h4>
            <div class="row">
                <?php foreach (['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month'] as $key => $label): ?>
                    <?php $summary = $inventoryService->getSalesSummary($key); ?>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header"><?= $label ?></div>
                            <div class="card-body">
                                <p>Total Sales: <?= $summary['total_sales'] ?></p>
                                <p>Revenue: ₦<?= number_format($summary['total_revenue'] ?? 0, 2) ?></p>
                                <p>Avg Ticket: ₦<?= number_format($summary['avg_ticket'] ?? 0, 2) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tab-pane fade" id="stock">
            <div class="row">
                <div class="col-md-6">
                    <h5>Low Stock Products</h5>
                    <?php $lowStock = $inventoryService->getLowStockProducts(); ?>
                    <?php if (empty($lowStock)): ?>
                        <p class="text-muted">No low stock items.</p>
                    <?php else: ?>
                        <table class="table table-striped">
                            <thead><tr><th>Product</th><th>Stock</th></tr></thead>
                            <tbody>
                                <?php foreach ($lowStock as $p): ?>
                                <tr><td><?= htmlspecialchars($p['name']) ?></td><td><?= $p['stock_quantity'] ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h5>Expiring Soon (Next 30 Days)</h5>
                    <?php $expiring = $inventoryService->getExpiringSoonProducts(); ?>
                    <?php if (empty($expiring)): ?>
                        <p class="text-muted">No expiring items.</p>
                    <?php else: ?>
                        <table class="table table-striped">
                            <thead><tr><th>Product</th><th>Expiry</th></tr></thead>
                            <tbody>
                                <?php foreach ($expiring as $p): ?>
                                <tr><td><?= htmlspecialchars($p['name']) ?></td><td><?= $p['expiry_date'] ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>