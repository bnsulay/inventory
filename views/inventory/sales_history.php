<?php include 'views/partials/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">📊 Sales History</h1>
        <div>
            <a href="index.php?controller=Inventory&action=sellProductForm" class="btn btn-success me-2">
                <i class="fas fa-plus-circle me-1"></i> New Sale
            </a>
            <button id="exportBtn" class="btn btn-outline-secondary">
                <i class="fas fa-file-export me-1"></i> Export CSV
            </button>
        </div>
    </div>

    <?php if (!empty($_GET['message'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= htmlspecialchars(urldecode($_GET['message'])); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Controls -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search customer, product...">
                </div>
                <div class="col-md-2">
                    <select id="statusFilter" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="paid">Paid</option>
                        <option value="partial">Partial</option>
                        <option value="unpaid">Unpaid</option>
                    </select>
                </div>
                <!-- <div class="col-md-3">
                    <select id="cashierFilter" class="form-select">
                        <option value="">All Cashiers</option>
                        <?php foreach ($cashiers as $cashier): ?>
                            <option value="<?= $cashier['user_id'] ?>">
                                <?= htmlspecialchars($cashier['username']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div> -->
                <div class="col-md-2">
                    <input type="date" id="dateFilter" class="form-control">
                </div>
                <div class="col-md-2">
                    <button id="clearFilters" class="btn btn-outline-secondary w-100">Clear Filters</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Count -->
    <div class="mb-3">
        <span id="resultsCount">Showing all <?= count($sales) ?> sales</span>
    </div>

    <!-- Sales Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="salesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Sale ID</th>
                            <th>Customer</th>
                            <th>Products</th>
                            <th>Total (₦)</th>
                            <th>Paid (₦)</th>
                            <th>Balance (₦)</th>
                            <th>Status</th>
                            <th>Cashier</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="salesTableBody">
                        <?php foreach ($sales as $sale): ?>
                        <tr data-status="<?= $sale['payment_status'] ?>" 
                            data-cashier="<?= $sale['sold_by'] ?>"
                            data-date="<?= date('Y-m-d', strtotime($sale['sold_at'])) ?>"
                            data-search="<?= strtolower($sale['customer_name'] . ' ' . ($sale['products'] ?? '')) ?>">
                            <td><strong><?= $sale['sale_id'] ?></strong></td>
                            <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                            <td>
                                <small><?= htmlspecialchars($sale['products'] ?? 'N/A') ?></small>
                            </td>
                            <td><?= number_format($sale['total_amount'], 2) ?></td>
                            <td><?= number_format($sale['amount_paid'], 2) ?></td>
                            <td><?= number_format($sale['balance'], 2) ?></td>
                            <td>
                                <?php if ($sale['payment_status'] === 'paid'): ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php elseif ($sale['payment_status'] === 'partial'): ?>
                                    <span class="badge bg-warning text-dark">Partial</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($sale['sold_by']) ?></td>
                            <td><?= date('M j, Y H:i', strtotime($sale['sold_at'])) ?></td>
                            <td>
                                <a href="index.php?controller=Inventory&action=printReceipt&sale_id=<?= $sale['sale_id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Print Receipt">Receipt
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- CSV Export Script -->
<script>
// Client-side search and filtering
let originalRows = document.querySelectorAll('#salesTableBody tr');

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    // const cashierFilter = document.getElementById('cashierFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;
    
    let visibleCount = 0;
    
    originalRows.forEach(row => {
        const matchesSearch = !searchTerm || row.dataset.search.includes(searchTerm);
        const matchesStatus = !statusFilter || row.dataset.status === statusFilter;
        // const matchesCashier = !cashierFilter || row.dataset.cashier === cashierFilter;
        const matchesDate = !dateFilter || row.dataset.date === dateFilter;
        
        if (matchesSearch && matchesStatus && matchesCashier && matchesDate) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('resultsCount').textContent = 
        `Showing ${visibleCount} of ${originalRows.length} sales`;
}

// Event listeners
document.getElementById('searchInput').addEventListener('input', filterTable);
document.getElementById('statusFilter').addEventListener('change', filterTable);
// document.getElementById('cashierFilter').addEventListener('change', filterTable);
document.getElementById('dateFilter').addEventListener('change', filterTable);

document.getElementById('clearFilters').addEventListener('click', function() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('cashierFilter').value = '';
    document.getElementById('dateFilter').value = '';
    filterTable();
});

// CSV Export
document.getElementById('exportBtn').addEventListener('click', function() {
    const rows = Array.from(originalRows).filter(row => row.style.display !== 'none');
    if (rows.length === 0) {
        alert('No sales to export!');
        return;
    }
    
    let csv = 'Sale ID,Customer,Products,Total,Paid,Balance,Status,Cashier,Date\n';
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const data = [
            cells[0].textContent.trim(),
            `"${cells[1].textContent.trim()}"`,
            `"${cells[2].textContent.trim()}"`,
            cells[3].textContent.trim().replace('₦', ''),
            cells[4].textContent.trim().replace('₦', ''),
            cells[5].textContent.trim().replace('₦', ''),
            cells[6].textContent.trim(),
            cells[7].textContent.trim(),
            cells[8].textContent.trim()
        ];
        csv += data.join(',') + '\n';
    });
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `sales_report_${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
});
</script>

<?php include 'views/partials/footer.php'; ?>