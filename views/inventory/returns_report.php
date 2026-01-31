<?php 
$pageTitle = "Returns Management";
include 'views/partials/header.php'; 
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">↩️ Returns Management</h1>
        <div>
            <a href="index.php?controller=Inventory&action=showCustomerReturnForm" class="btn btn-outline-primary me-2">
                <i class="fas fa-user"></i> Customer Return
            </a>
            <a href="index.php?controller=Inventory&action=showSupplierReturnForm" class="btn btn-outline-warning">
                <i class="fas fa-truck"></i> Supplier Return
            </a>
        </div>
    </div>

    <?php if (!empty($_GET['message'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= htmlspecialchars(urldecode($_GET['message'])); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="card shadow-sm">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="returnsTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="customer-tab" data-bs-toggle="tab" href="#customer">Customer Returns</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="supplier-tab" data-bs-toggle="tab" href="#supplier">Supplier Returns</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="returnsTabContent">
                
                <!-- Customer Returns -->
                <div class="tab-pane fade show active" id="customer">
                    <?php if (!empty($customerReturns)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Return ID</th>
                                        <th>Sale ID</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Reason</th>
                                        <th>Returned By</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customerReturns as $r): ?>
                                    <tr>
                                        <td><?= $r['return_id'] ?></td>
                                        <td><?= $r['sale_id'] ?></td>
                                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                                        <td><?= $r['quantity_returned'] ?></td>
                                        <td><?= htmlspecialchars($r['reason']) ?></td>
                                        <td><?= htmlspecialchars($r['returned_by']) ?></td>
                                        <td><?= date('M j, Y H:i', strtotime($r['returned_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No customer returns yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Supplier Returns -->
                <div class="tab-pane fade" id="supplier">
                    <?php if (!empty($supplierReturns)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Reason</th>
                                        <th>Processed By</th>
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
                                        <td><?= htmlspecialchars($r['processed_by']) ?></td>
                                        <td><?= date('M j, Y H:i', strtotime($r['processed_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No supplier returns yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>