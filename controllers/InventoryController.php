<?php

class InventoryController {
    private $securityService;
    private $inventoryService;

    public function __construct(SecurityService $securityService) {
        $this->securityService = $securityService;
        $this->inventoryService = new InventoryService();
    }

    

    

    public function processSale() {
        $this->requireAttendantAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=Inventory&action=sellProductForm');
            exit();
        }

        $cartItems = json_decode($_POST['cart_items'] ?? '[]', true);
        $customerName = trim($_POST['customer_name'] ?? 'Walk-in Customer');
        $customerType = in_array($_POST['customer_type'], ['walk-in', 'regular']) ? $_POST['customer_type'] : 'walk-in';
        $soldBy = $_SESSION['user_id'] ?? 0;

        if (empty($cartItems) || $soldBy <= 0) {
            $message = urlencode("Invalid sale data.");
            header("Location: index.php?controller=Inventory&action=sellProductForm&message=$message");
            exit();
        }

        // Recalculate total to prevent client-side manipulation
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
        }

        $isFullPayment = ($_POST['payment_full'] ?? '1') === '1';
        $amountPaid = $isFullPayment ? $totalAmount : (float)($_POST['amount_paid'] ?? 0);
        if ($amountPaid < 0 || $amountPaid > $totalAmount) {
            $message = urlencode("Invalid payment amount.");
            header("Location: index.php?controller=Inventory&action=sellProductForm&message=$message");
            exit();
        }

        if ($amountPaid >= $totalAmount) {
            $paymentStatus = 'paid';
        } elseif ($amountPaid > 0) {
            $paymentStatus = 'partial';
        } else {
            $paymentStatus = 'unpaid';
        }

        $result = $this->inventoryService->processSale(
            $cartItems, $customerName, $customerType, $soldBy, $totalAmount, $amountPaid, $paymentStatus
        );

        $message = urlencode($result['message']);
        header("Location: index.php?controller=Inventory&action=sellProductForm&message=$message");
        exit();
    }

    

        // ================= RETURNS =================
    

    public function processCustomerReturn() {
        $this->requireAttendantAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=Inventory&action=showCustomerReturnForm');
            exit();
        }

        $saleId = (int)($_POST['sale_id'] ?? 0);
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        $returnedBy = $_SESSION['user_id'] ?? 0;

        // Validate
        if (!$saleId || !$productId || $quantity <= 0 || empty($reason)) {
            $message = urlencode("Invalid return data. Please fill all fields.");
            header("Location: index.php?controller=Inventory&action=showCustomerReturnForm&message=$message");
            exit();
        }

        // After fetching sale details
        $saleDetails = $this->inventoryService->getSaleWithItems($saleId);
        if (!$saleDetails) {
            $message = urlencode("Sale not found.");
            header("Location: index.php?controller=Inventory&action=showCustomerReturnForm&message=$message");
            exit();
        }

        // Find the sold quantity for this product
        $soldQty = 0;
        foreach ($saleDetails['items'] as $item) {
            if ($item['product_id'] == $productId) {
                $soldQty = $item['quantity'];
                break;
            }
        }

        if ($quantity > $soldQty) {
            $message = urlencode("Cannot return more than {$soldQty} units (originally sold).");
            header("Location: index.php?controller=Inventory&action=showCustomerReturnForm&message=$message");
            exit();
        }

        $result = $this->inventoryService->processCustomerReturn($saleId, $productId, $quantity, $reason, $returnedBy);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Inventory&action=showCustomerReturnForm&message=$message");
        exit();
    }

    public function showSupplierReturnForm() {
        $this->requireManagerAccess();
        $products = $this->inventoryService->getAllProducts();
        include 'views/inventory/supplier_return.php';
    }

    public function processSupplierReturn() {
        $this->requireAttendantAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=Inventory&action=showSupplierReturnForm');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        $processedBy = $_SESSION['user_id'] ?? 0;

        $result = $this->inventoryService->processSupplierReturn($productId, $quantity, $reason, $processedBy);
        $message = urlencode($result['message']);
        header("Location: index.php?controller=Inventory&action=showSupplierReturnForm&message=$message");
        exit();
    }

    public function viewReturnsReport() {
        $this->requireAttendantAccess();
        $customerReturns = $this->inventoryService->getRecentCustomerReturns(50);
        $supplierReturns = $this->inventoryService->getRecentSupplierReturns(50);
        include 'views/inventory/returns_report.php';
    }

    // In InventoryController.php
    private function requireManagerAccess() {
        if (!$this->securityService->checkAccess('Manager')) {
            header("Location: index.php?controller=User&action=permissionDenied");
            exit();
        }
    }

   

    public function showCustomerReturnForm() {
        $this->requireManagerAccess();
        $sales = $this->inventoryService->getRecentSales(50);
        
        $selectedSaleId = $_GET['sale_id'] ?? null;
        $saleItems = [];
        if ($selectedSaleId) {
            $saleDetails = $this->inventoryService->getSaleWithItems($selectedSaleId);
            if ($saleDetails) {
                $saleItems = $saleDetails['items'];
            }
        }

        include 'views/inventory/customer_return.php';
    }
    // In InventoryController.php
    public function printReceipt() {
        $this->requireAttendantAccess();
        
        $saleId = $_GET['sale_id'] ?? 0;
        if (!$saleId || !is_numeric($saleId)) {
            header("Location: index.php?controller=Inventory&action=viewSalesHistory&message=" . urlencode("Invalid sale ID."));
            exit();
        }

        $sale = $this->inventoryService->getSaleWithItems($saleId);
        if (!$sale) {
            header("Location: index.php?controller=Inventory&action=viewSalesHistory&message=" . urlencode("Sale not found."));
            exit();
        }

        // Include receipt view (no header/footer)
        include 'views/inventory/receipt.php';
    }

    
  

    // In controllers/InventoryController.php

//     public function viewSalesHistory() {
//     $this->requireAttendantAccess();
    
//     $filters = [
//         'sale_id' => trim($_GET['sale_id'] ?? ''),
//         'customer_name' => trim($_GET['customer_name'] ?? ''),
//         'product_name' => trim($_GET['product_name'] ?? ''),
//         'cashier' => trim($_GET['cashier'] ?? '')
//     ];
    
//     $filters = array_filter($filters, function($value) {
//         return $value !== '';
//     });
    
//     $sales = $this->inventoryService->searchSales($filters, 100);
//     include 'views/inventory/sales_history.php';
// }


//#########################################
//                  ATTENDANT
//###########################################
    // At the top of InventoryController.php
    private function requireAttendantAccess() {
        if (!$this->securityService->checkAccess('Attendant')) {
            header("Location: index.php?controller=User&action=permissionDenied");
            exit();
        }
    }

    // Apply to all actions
    public function sellProductForm() {
        $this->requireAttendantAccess(); // ← Only attendants
        $products = $this->inventoryService->getAllProducts();
        include 'views/inventory/sell_product.php';
    }


    // public function viewSalesHistory() {
    //     $this->requireAttendantAccess(); // ← Only attendants
    //     $userId = $_SESSION['user_id'] ?? 0;
    //     $sales = $this->inventoryService->getSalesByUser($userId, 100); // ← Only THEIR sales
    //     include 'views/inventory/sales_history.php';
    // }
    public function viewSalesHistory() {
    $this->requireAttendantAccess();
    
    // Get complete sales data
    $sales = $this->inventoryService->getCompleteSales(100);
    
    $userId = $_SESSION['user_id'] ?? 0;
    $userDAO = new UserDAO();
    $cashiers = $userDAO->getAllUsers(); // Only attendants/managers who can sell
    
    include 'views/inventory/sales_history.php';
}


}