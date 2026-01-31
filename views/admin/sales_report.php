<?php include 'views/partials/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            📈 Sales Report - 
            <?php 
            $periodLabels = ['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month'];
            echo $periodLabels[$period] ?? 'Custom Period';
            ?>
        </h1>
        <div>
            <a href="index.php?controller=Admin&action=viewReports" class="btn btn-outline-secondary me-2">← Back</a>
            <div class="btn-group">
                <a href="index.php?controller=Admin&action=viewSalesReport&period=today" class="btn btn-sm <?= $period === 'today' ? 'btn-primary' : 'btn-outline-primary' ?>">Today</a>
                <a href="index.php?controller=Admin&action=viewSalesReport&period=week" class="btn btn-sm <?= $period === 'week' ? 'btn-primary' : 'btn-outline-primary' ?>">Week</a>
                <a href="index.php?controller=Admin&action=viewSalesReport&period=month" class="btn btn-sm <?= $period === 'month' ? 'btn-primary' : 'btn-outline-primary' ?>">Month</a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Sales</h5>
                    <h2><?= $summary['total_sales'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Revenue</h5>
                    <h2>₦<?= number_format($summary['total_revenue'] ?? 0, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Avg Ticket</h5>
                    <h2>₦<?= number_format($summary['avg_ticket'] ?? 0, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Pending</h5>
                    <h2><?= ($summary['partial_count'] ?? 0) + ($summary['unpaid_count'] ?? 0) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Detailed Sales List</h2>
        </div>
        <div class="card-body">
            <?php if (!empty($sales)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sale ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Cashier</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td><?= $sale['sale_id'] ?></td>
                                <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                                <td>₦<?= number_format($sale['total_amount'], 2) ?></td>
                                <td>
                                    <?php if ($sale['payment_status'] === 'paid'): ?>
                                        <span class="badge bg-success">Paid</span>
                                    <?php elseif ($sale['payment_status'] === 'partial'): ?>
                                        <span class="badge bg-warning">Partial</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($sale['cashier']) ?></td>
                                <td><?= date('M j, Y H:i', strtotime($sale['sold_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center">No sales found for this period.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>