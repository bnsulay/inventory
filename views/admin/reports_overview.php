<?php include 'views/partials/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">📊 Reports Dashboard</h1>
        <a href="index.php?controller=Admin&action=dashboard" class="btn btn-outline-secondary">
            ← Back to Dashboard
        </a>
    </div>

    <div class="row">
        <!-- Sales Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Sales Reports</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">View Details</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="index.php?controller=Admin&action=viewSalesReport&period=today" class="btn btn-sm btn-primary">Today</a>
                    <a href="index.php?controller=Admin&action=viewSalesReport&period=week" class="btn btn-sm btn-outline-primary">Week</a>
                </div>
            </div>
        </div>

        <!-- Stock Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stock Alerts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">View Details</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="index.php?controller=Admin&action=viewStockReport" class="btn btn-sm btn-warning">View Report</a>
                </div>
            </div>
        </div>

        <!-- Returns Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Returns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">View Details</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="index.php?controller=Admin&action=viewReturnsReport" class="btn btn-sm btn-danger">View Report</a>
                </div>
            </div>
        </div>

        <!-- Expiry Card -->
        <div class="col-md-3">
            <?php 
            $expiringCount = count($this->inventoryService->getExpiringSoonProducts());
            $expiredCount = count($this->inventoryService->getExpiredProducts());
            ?>
            <div class="card shadow-sm border-left-info">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Expiry Alerts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $expiringCount ?> expiring<br>
                                <?= $expiredCount ?> expired
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="index.php?controller=Admin&action=viewStockReport" class="btn btn-sm btn-info">View Details</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>