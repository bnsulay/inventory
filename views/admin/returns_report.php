<?php include 'views/partials/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">↩️ Returns Report</h1>
        <a href="index.php?controller=Admin&action=viewReports" class="btn btn-outline-secondary">← Back</a>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Customer Returns</h5>
                    <h2><?= $summary['customer_returns'] ?></h2>
                    <small><?= $summary['customer_qty'] ?> items</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Supplier Returns</h5>
                    <h2><?= $summary['supplier_returns'] ?></h2>
                    <small><?= $summary['supplier_qty'] ?> items</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Customer Returns -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h2 class="h5 mb-0">Customer Returns (Last 50)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($customerReturns)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Return ID</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Reason</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customerReturns as $r): ?>
                                    <tr>
                                        <td><?= $r['return_id'] ?></td>
                                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                                        <td><?= $r['quantity_returned'] ?></td>
                                        <td><?= htmlspecialchars($r['reason']) ?></td>
                                        <td><?= date('M j, Y', strtotime($r['returned_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No customer returns found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Supplier Returns -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h2 class="h5 mb-0">Supplier Returns (Last 50)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($supplierReturns)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Reason</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($supplierReturns as $r): ?>
                                    <tr>
                                        <td><?= $r['id'] ?></td>
                                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                                        <td><?= $r['quantity_returned'] ?></td>
                                        <td><?= htmlspecialchars($r['reason']) ?></td>
                                        <td><?= date('M j, Y', strtotime($r['processed_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No supplier returns found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>