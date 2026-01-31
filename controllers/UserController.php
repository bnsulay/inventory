<?php

class UserController {
    private $securityService;

    public function __construct(SecurityService $service) {
        $this->securityService = $service;
    }
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 🔒 CSRF Token Validation
            if (!$this->securityService->validateCSRFToken($_POST['csrf_token'] ?? '')) {
                $errorMessage = "Security token mismatch. Please try again.";
                require_once ROOT_PATH . 'login.php';
                exit();
            }

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $authResult = $this->securityService->authenticate($username, $password);

            if ($authResult['success']) {
                $userRole = $_SESSION['user_role'] ?? 'Attendant';
                $redirect = ($userRole === 'Admin') 
                    ? 'index.php?controller=Admin&action=dashboard'
                    : 'index.php?controller=Inventory&action=sellProductForm';
                header("Location: $redirect");
                exit();
            } else {
                $errorMessage = $authResult['message'];
                require_once ROOT_PATH . 'login.php';
            }
        } else {
            require_once ROOT_PATH . 'login.php';
        }
    }

    public function register() {
        // Handle POST request (form submission)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 🔒 Step 1: CSRF Token Validation
            if (!$this->securityService->validateCSRFToken($_POST['csrf_token'] ?? '')) {
                $errorMessage = "Security token mismatch. Please try again.";
                require_once ROOT_PATH . 'register.php';
                exit();
            }

            // 🧹 Step 2: Input Sanitization
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'Attendant';
            $fullName = trim($_POST['full_name'] ?? '');

            // ✅ Step 3: Validation
            if (empty($username) || strlen($password) < 6) {
                $errorMessage = "Username is required and password must be at least 6 characters.";
            } else {
                // 🚀 Step 4: Delegate to service layer
                $result = $this->securityService->registerUser($username, $password, $role, $fullName);
                
                if ($result['success']) {
                    // ✅ Success: redirect to login
                    header("Location: index.php?controller=User&action=login&message=" . urlencode("Registration successful! You can now log in."));
                    exit();
                } else {
                    // ❌ Failure: show error
                    $errorMessage = $result['message'];
                }
            }
        }

        // 🖼️ Always load the registration form (for GET requests or failed POST)
        require_once ROOT_PATH . 'register.php';
    }

    public function logout() {
        $this->securityService->logout();
        header("Location: index.php?controller=User&action=login");
        exit();
    }

    public function permissionDenied() {
        http_response_code(403);
        echo "<h2>Access Denied</h2><p>You don't have permission to view this page.</p>";
        exit();
    }
}