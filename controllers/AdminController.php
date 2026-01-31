<?php

class AdminController {
    private $securityService;
    private $inventoryService;

    public function __construct(SecurityService $service) {
        $this->securityService = $service;
        $this->inventoryService = new InventoryService();
    }

    private function requireAdminAccess() {
        if (!$this->securityService->checkAccess('Admin')) {
            header("Location: index.php?controller=User&action=permissionDenied");
            exit();
        }
    }

    // ================= USER MANAGEMENT =================
    public function manageUsers() {
        $this->requireAdminAccess();
        $userDAO = new UserDAO();
        $users = $userDAO->getAllUsers();
        require_once 'views/admin/manage_users.php';
    }

    public function createUser() {
        $this->requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?controller=Admin&action=manageUsers");
            exit();
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'Attendant';
        $fullName = trim($_POST['full_name'] ?? '');

        $result = $this->securityService->registerUser($username, $password, $role, $fullName);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Admin&action=manageUsers&message=$message");
        exit();
    }

    public function updateUser() {
        $this->requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?controller=Admin&action=manageUsers");
            exit();
        }

        $id = (int)($_POST['id'] ?? 0);
        $fullName = trim($_POST['full_name'] ?? '');
        $role = $_POST['role'] ?? '';

        $result = $this->securityService->updateUser($id, $fullName, $role);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Admin&action=manageUsers&message=$message");
        exit();
    }

    public function deleteUser() {
        $this->requireAdminAccess();
        $id = $_GET['id'] ?? 0;
        $result = $this->securityService->deleteUser($id);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Admin&action=manageUsers&message=$message");
        exit();
    }

    // ================= PRODUCT MANAGEMENT =================
    public function manageInventory() {
        $this->requireAdminAccess();
        $products = $this->inventoryService->getAllProducts();
        require_once 'views/admin/manage_inventory.php';
    }

        public function createProduct() {
            $this->requireAdminAccess();
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header("Location: index.php?controller=Admin&action=manageInventory");
                exit();
            }

            $name = trim($_POST['name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $wholesalePrice = !empty($_POST['wholesale_price']) ? (float)$_POST['wholesale_price'] : null;
            $wholesaleMinQty = !empty($_POST['wholesale_min_qty']) ? (int)$_POST['wholesale_min_qty'] : null;
            $stock = (int)($_POST['stock_quantity'] ?? 0);
            $lowThreshold = (int)($_POST['low_threshold'] ?? 10);
            $highThreshold = (int)($_POST['high_threshold'] ?? 50);
            $expiryDate = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null; // ✅ NEW

            $result = $this->inventoryService->addNewProduct(
                $name, $price, $wholesalePrice, $wholesaleMinQty, 
                $stock, $lowThreshold, $highThreshold, $expiryDate // ✅ Pass it
            );
            
            $message = urlencode($result['message']);
            header("Location: index.php?controller=Admin&action=manageInventory&message=$message");
            exit();
        }

        

    

    // ================= DASHBOARD =================

    //     public function dashboard() {
    //     $this->requireAdminAccess();
        
    //     $userDAO = new UserDAO();
    //     $totalUsers = count($userDAO->getAllUsers());
    //     $products = $this->inventoryService->getAllProducts();
    //     $lowStockCount = 0;
    //     $expiringSoonCount = 0;
    //     $totalValue = 0;

    //     foreach ($products as $p) {
    //         $totalValue += $p['price'] * $p['stock_quantity'];
    //         if ($p['is_low_stock']) $lowStockCount++;
    //         if (!empty($p['expiry_date'])) {
    //             $expiry = new DateTime($p['expiry_date']);
    //             $now = new DateTime();
    //             $diff = $now->diff($expiry);
    //             if ($expiry > $now && $diff->days <= 30) {
    //                 $expiringSoonCount++;
    //             }
    //         }
    //     }

    //     $expiringSoonCount = 0;
    //     foreach ($products as $p) {
    //         if ($p['expiry_status'] === 'expiring_soon') {
    //             $expiringSoonCount++;
    //         }
    //     }

    //     // Recent sales
    //     $recentSales = $this->inventoryService->getRecentSales(10);

    //     include 'views/admin/dashboard.php';
    // }


    // In AdminController.php
    public function addUserForm() {
        $this->requireAdminAccess();
        include 'views/admin/add_user.php';
    }
    public function editUser() {
        $this->requireAdminAccess();
        $id = $_GET['id'] ?? 0;
        
        // Validate ID
        if (!is_numeric($id) || $id <= 0) {
            header("Location: index.php?controller=Admin&action=manageUsers&message=" . urlencode("Invalid user ID."));
            exit();
        }

        $userDAO = new UserDAO();
        $user = $userDAO->getUserById($id);
        
        if (!$user) {
            header("Location: index.php?controller=Admin&action=manageUsers&message=" . urlencode("User not found."));
            exit();
        }

        include 'views/admin/edit_user.php';
    }

        public function viewAuditLog() {
        $this->requireAdminAccess();
        
        $auditLogDAO = new AuditLogDAO();
        $logs = $auditLogDAO->getAllLogs(50); // Show last 50 logs
        $totalLogs = $auditLogDAO->getTotalLogCount();
        
        include 'views/admin/audit_log.php';
    }

    // ... existing code ...

public function editProduct() {
    $this->requireAdminAccess();
    
    $id = $_GET['id'] ?? null;
    if (!$id || !is_numeric($id)) {
        header("Location: index.php?controller=Admin&action=manageInventory&message=" . urlencode("Invalid product ID."));
        exit();
    }

    $product = $this->inventoryService->getSingleProduct((int)$id);
    if (!$product) {
        header("Location: index.php?controller=Admin&action=manageInventory&message=" . urlencode("Product not found."));
        exit();
    }

    include 'views/admin/edit_product.php';
}

public function updateProduct() {
    $this->requireAdminAccess();
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: index.php?controller=Admin&action=manageInventory");
        exit();
    }

    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $wholesalePrice = !empty($_POST['wholesale_price']) ? (float)$_POST['wholesale_price'] : null;
    $wholesaleMinQty = !empty($_POST['wholesale_min_qty']) ? (int)$_POST['wholesale_min_qty'] : null;
    $stock = (int)($_POST['stock_quantity'] ?? 0);
    $lowThreshold = (int)($_POST['low_threshold'] ?? 10);
    $highThreshold = (int)($_POST['high_threshold'] ?? 50);
    $expiryDate = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;

    $result = $this->inventoryService->updateProductDetails(
        $id, $name, $price, $wholesalePrice, $wholesaleMinQty, $stock, $lowThreshold, $highThreshold, $expiryDate
    );
    
    $message = urlencode($result['message']);
    header("Location: index.php?controller=Admin&action=manageInventory&message=$message");
    exit();
}

    public function deleteProduct() {
        $this->requireAdminAccess();
        $id = (int)($_GET['id'] ?? 0);
        
        $result = $this->inventoryService->deleteProduct($id);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Admin&action=manageInventory&message=$message");
        exit();
    }
        // ================= REPORTS =================
    public function viewReports() {
        $this->requireAdminAccess();
        include 'views/admin/reports_overview.php';
    }

    public function viewSalesReport() {
        $this->requireAdminAccess();
        $period = $_GET['period'] ?? 'today';
        $summary = $this->inventoryService->getSalesSummary($period);
        $sales = $this->inventoryService->getSalesList($period);
        include 'views/admin/sales_report.php';
    }

    public function viewStockReport() {
        $this->requireAdminAccess();
        $lowStock = $this->inventoryService->getLowStockProducts();
        $expiringSoon = $this->inventoryService->getExpiringSoonProducts();
        $expired = $this->inventoryService->getExpiredProducts();
        include 'views/admin/stock_report.php';
    }

    public function viewReturnsReport() {
        $this->requireAdminAccess();
        $summary = $this->inventoryService->getReturnsSummary();
        $customerReturns = $this->inventoryService->getRecentCustomerReturns(50);
        $supplierReturns = $this->inventoryService->getRecentSupplierReturns(50);
        include 'views/admin/returns_report.php';
    }
    public function dashboard() {
        $this->requireAdminAccess();
        
        // Get DB connection once
        $db = DB::getInstance()->getConnection();
        
        // ✅ 1. Total Users
        $totalUsers = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        
        // ✅ 2. Total Products
        $totalProducts = (int)$db->query("SELECT COUNT(*) FROM products")->fetchColumn();
        
        // ✅ 3. Low Stock Alerts
        $lowStockCount = (int)$db->query("
            SELECT COUNT(*) 
            FROM products 
            WHERE stock_quantity <= low_stock_threshold
        ")->fetchColumn();
        
        // ✅ 4. Expiring Soon (next 30 days)
        $expiringSoonCount = (int)$db->query("
            SELECT COUNT(*) 
            FROM products 
            WHERE expiry_date IS NOT NULL 
            AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ")->fetchColumn();
        
        // ✅ 5. Total Inventory Value
        $totalValue = (float)$db->query("
            SELECT COALESCE(SUM(retail_price * stock_quantity), 0) 
            FROM products
        ")->fetchColumn();
        
        // ✅ 6. Today's Sales Count & Revenue
        $todaySales = $db->query("
            SELECT 
                COUNT(*) as sales_count,
                COALESCE(SUM(total_amount), 0) as revenue
            FROM sales_headers 
            WHERE DATE(sold_at) = CURDATE()
        ")->fetch();
        $todaySalesCount = (int)$todaySales['sales_count'];
        $todayRevenue = (float)$todaySales['revenue'];
        
        // ✅ 7. Recent Sales (for table)
        $recentSales = $db->query("
            SELECT 
                sale_id,
                customer_name,
                total_amount,
                payment_status,
                sold_at,
                (SELECT username FROM users WHERE user_id = sold_by) as sold_by
            FROM sales_headers 
            ORDER BY sold_at DESC 
            LIMIT 10
        ")->fetchAll();
        
        include 'views/admin/dashboard.php';
    }

    public function searchProducts() {
        $this->requireAdminAccess();
        $query = $_GET['q'] ?? '';
        
        if (strlen($query) < 2) {
            echo json_encode([]);
            exit();
        }
        
        $products = $this->inventoryService->searchProducts($query);
        echo json_encode($products);
        exit();
    }
}