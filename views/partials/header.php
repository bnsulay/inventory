<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'OrbStock') ?> - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #f8f9fa;
            --sidebar-hover: #e9ecef;
            --sidebar-active: #0d6efd;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            padding-top: 56px;
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #495057;
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0;
            border-radius: 0.375rem;
        }
        .sidebar .nav-link:hover {
            background: var(--sidebar-hover);
        }
        .sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: white !important;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .navbar-toggler {
                display: block !important;
            }
        }
    </style>
</head>
<body>

<!-- Top Navbar (Mobile Toggle) -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" id="sidebarToggle">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand d-none d-lg-block" href="#">OrbStock</a>
        <div class="d-flex align-items-center">
            <?php if (isset($_SESSION['username'])): ?>
                <span class="me-3">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="index.php?controller=User&action=logout" class="btn btn-outline-danger btn-sm">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="p-3">
        <h5 class="text-primary mb-4">OrbStock</h5>
        <ul class="nav flex-column">

            <!-- Admin Menu -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['REQUEST_URI']) === 'index.php?controller=Admin&action=dashboard' ? 'active' : '' ?>" 
                       href="index.php?controller=Admin&action=dashboard">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'manageUsers') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Admin&action=manageUsers">
                        <i class="bi bi-people me-2"></i>Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'manageInventory') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Admin&action=manageInventory">
                        <i class="bi bi-box-seam me-2"></i>Products
                    </a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link <?= ($_GET['controller'] ?? '') === 'Inventory' && ($_GET['action'] ?? '') === 'viewReturnsReport' ? 'active' : '' ?>" 
                    href="index.php?controller=Inventory&action=viewReturnsReport">
                        <i class="fas fa-undo me-2"></i> Returns
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'viewReports') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Admin&action=viewReports">
                        <i class="bi bi-bar-chart me-2"></i>Reports
                    </a>
                </li>
            <?php endif; ?>

            <!-- Manager & Attendant Menu -->
            <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['Manager', 'Attendant'])): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'sellProductForm') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Inventory&action=sellProductForm">
                        <i class="bi bi-cart-plus me-2"></i>New Sale
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'viewSalesHistory') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Inventory&action=viewSalesHistory">
                        <i class="bi bi-receipt me-2"></i>Sales History
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'showCustomerReturnForm') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Inventory&action=showCustomerReturnForm">
                        <i class="bi bi-arrow-return-left me-2"></i>Customer Return
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'showSupplierReturnForm') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Inventory&action=showSupplierReturnForm">
                        <i class="bi bi-arrow-return-right me-2"></i>Supplier Return
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'viewReturnsReport') !== false ? 'active' : '' ?>" 
                       href="index.php?controller=Inventory&action=viewReturnsReport">
                        <i class="bi bi-journal-text me-2"></i>Returns Report
                    </a>
                </li>
            <?php endif; ?>

            <!-- All Roles -->
            <li class="nav-item mt-3">
                <a class="nav-link" href="index.php?controller=User&action=logout">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Main Content Area -->
<div class="main-content">