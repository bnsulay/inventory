<?php 
$pageTitle = "Inventory Management";
include 'views/partials/header.php'; 
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">📦 Inventory Management</h1>
        <div>
            <a href="index.php?controller=Admin&action=dashboard" class="btn btn-outline-secondary me-2">
                ← Dashboard
            </a>
            <a href="index.php?controller=Admin&action=manageUsers" class="btn btn-outline-secondary">
                👥 Manage Users
            </a>
        </div>
    </div>

    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-<?= strpos($_GET['message'], 'failed') !== false ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Add Product Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">➕ Add New Product</h2>
        </div>
        <div class="card-body">
            <form action="index.php?controller=Admin&action=createProduct" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g., Paracetamol 500mg" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Retail Price (₦)</label>
                    <input type="number" name="price" class="form-control" step="0.01" placeholder="10.99" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" name="stock_quantity" class="form-control" placeholder="100" required>
                </div>
                
                <!-- WHOLESALE FIELDS -->
                <div class="col-md-3">
                    <label class="form-label">Wholesale Qty</label>
                    <input type="number" name="wholesale_min_qty" class="form-control" placeholder="Min qty for wholesale">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Wholesale Price (₦)</label>
                    <input type="number" step="0.01" name="wholesale_price" class="form-control" placeholder="8.50">
                </div>
                
                <!-- STOCK THRESHOLDS -->
                <div class="col-md-3">
                    <label class="form-label">Low Stock Alert</label>
                    <input type="number" name="low_threshold" class="form-control" placeholder="10" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">High Stock Level</label>
                    <input type="number" name="high_threshold" class="form-control" placeholder="50" required>
                </div>
                
                <!-- EXPIRY DATE FIELD -->
                <div class="col-md-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control">
                    <small class="text-muted">Leave blank if not applicable</small>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus-circle me-1"></i> Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="productSearch" class="form-control" placeholder="Search products by name, ID, or status...">
            </div>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-outline-secondary" onclick="toggleFilters()">
                <i class="fas fa-filter me-1"></i> Filters
            </button>
        </div>
    </div>

    <!-- Filter Panel -->
    <div id="filterPanel" class="card mb-4" style="display:none;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <select id="statusFilter" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="low">Low Stock</option>
                        <option value="medium">Medium Stock</option>
                        <option value="high">High Stock</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="expiryFilter" class="form-select">
                        <option value="">All Expiry</option>
                        <option value="expiring">Expiring Soon</option>
                        <option value="expired">Expired</option>
                        <option value="valid">Valid</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">📋 Current Inventory 
                <span id="productCount">(<?= count($products ?? []) ?> Items)</span>
            </h2>
            <span class="badge bg-light text-dark"><?= date('Y-m-d H:i') ?></span>
        </div>
        <div class="card-body">
            <?php if (!empty($products)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="inventoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Price (₦)</th>
                                <th>Stock</th>
                                <th>Low/High</th>
                                <th>Total Value (₦)</th>
                                <th>Status</th>
                                <th>Expiry</th>
                                <!-- <th>Created</th> -->
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            <?php foreach ($products as $product): 
                                $stock = (int)($product['stock_quantity'] ?? 0);
                                $low = (int)($product['low_stock_threshold'] ?? 10);
                                $high = (int)($product['high_stock_threshold'] ?? 50);
                                $totalValue = ($product['retail_price'] ?? 0) * $stock;

                                // Status calculation
                                if ($stock <= $low) {
                                    $statusClass = 'bg-danger';
                                    $statusText = 'Low Stock';
                                    $statusValue = 'low';
                                } elseif ($stock >= $high) {
                                    $statusClass = 'bg-success';
                                    $statusText = 'High Stock';
                                    $statusValue = 'high';
                                } else {
                                    $statusClass = 'bg-warning';
                                    $statusText = 'Medium';
                                    $statusValue = 'medium';
                                }

                                // Expiry status
                                $expiryStatus = 'valid';
                                if (!empty($product['expiry_date'])) {
                                    $expiryDate = new DateTime($product['expiry_date']);
                                    $now = new DateTime();
                                    
                                    if ($expiryDate < $now) {
                                        $expiryStatus = 'expired';
                                    } elseif ($expiryDate <= $now->add(new DateInterval('P30D'))) {
                                        $expiryStatus = 'expiring';
                                    }
                                }
                            ?>
                            <tr data-status="<?= $statusValue ?>" 
                                data-expiry="<?= $expiryStatus ?>" 
                                data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>"
                                data-id="<?= $product['id'] ?>">
                                <td><strong><?= $product['id'] ?></strong></td>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= number_format($product['retail_price'], 2) ?></td>
                                <td><strong><?= $stock ?></strong></td>
                                <td><?= $low ?> / <?= $high ?></td>
                                <td><?= number_format($totalValue, 2) ?></td>
                                <td>
                                    <span class="badge <?= $statusClass ?> text-white px-3 py-2">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($product['expiry_date'])): ?>
                                        <?= $product['expiry_date'] ?>
                                        <?php if ($expiryStatus === 'expired'): ?>
                                            <span class="badge bg-danger ms-1">EXPIRED</span>
                                        <?php elseif ($expiryStatus === 'expiring'): ?>
                                            <span class="badge bg-warning ms-1">Soon</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <!-- <td><?= date('M j, Y', strtotime($product['created_at'])) ?></td> -->
                                <td class="text-end">
                                    <a href="index.php?controller=Admin&action=editProduct&id=<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="index.php?controller=Admin&action=deleteProduct&id=<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete <?= addslashes(htmlspecialchars($product['name'])) ?>?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No products in inventory</h4>
                    <p class="text-muted">Add your first product using the form above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Returns Management -->
    <div class="mt-4">
        <h3>↩️ Returns Management</h3>
        <div class="d-flex gap-2">
            <a href="index.php?controller=Inventory&action=showCustomerReturnForm" class="btn btn-warning">
                <i class="fas fa-undo me-1"></i> Customer Return
            </a>
            <a href="index.php?controller=Inventory&action=showSupplierReturnForm" class="btn btn-danger">
                <i class="fas fa-truck-loading me-1"></i> Supplier Return
            </a>
            <a href="index.php?controller=Inventory&action=viewReturnsReport" class="btn btn-info">
                <i class="fas fa-file-alt me-1"></i> Returns Report
            </a>
        </div>
    </div>
</div>

<script>
// Initialize filtering after DOM loads
document.addEventListener('DOMContentLoaded', function() {
    // Store all products data for filtering
    let allProducts = [];
    document.querySelectorAll('#inventoryTableBody tr').forEach(row => {
        allProducts.push({
            element: row,
            name: row.dataset.name || '',
            id: row.dataset.id || '',
            status: row.dataset.status || '',
            expiry: row.dataset.expiry || ''
        });
    });

    // Toggle filter panel
    window.toggleFilters = function() {
        const panel = document.getElementById('filterPanel');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    };

    // Filter products
    function filterProducts() {
        const searchTerm = document.getElementById('productSearch').value.toLowerCase().trim();
        const statusFilter = document.getElementById('statusFilter').value;
        const expiryFilter = document.getElementById('expiryFilter').value;
        
        let visibleCount = 0;
        
        allProducts.forEach(product => {
            const matchesSearch = !searchTerm || 
                product.name.includes(searchTerm) || 
                product.id.includes(searchTerm);
            const matchesStatus = !statusFilter || product.status === statusFilter;
            const matchesExpiry = !expiryFilter || product.expiry === expiryFilter;
            
            if (matchesSearch && matchesStatus && matchesExpiry) {
                product.element.style.display = '';
                visibleCount++;
            } else {
                product.element.style.display = 'none';
            }
        });
        
        // Update count
        document.getElementById('productCount').textContent = `(${visibleCount} Items)`;
    }

    // Add event listeners
    document.getElementById('productSearch').addEventListener('input', filterProducts);
    document.getElementById('statusFilter').addEventListener('change', filterProducts);
    document.getElementById('expiryFilter').addEventListener('change', filterProducts);

    // Initialize
    filterProducts();
});
</script>

<?php include 'views/partials/footer.php'; ?>