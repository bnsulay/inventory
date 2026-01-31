<?php

class SecurityService {
    private $userDAO;
    private $auditLogDAO;

    public function __construct() {
        $this->userDAO = new UserDAO();
        $this->auditLogDAO = new AuditLogDAO();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

        public function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function authenticate($username, $password) {
        $userData = $this->userDAO->authenticate($username, $password);
        if ($userData) {
            $_SESSION['user_id'] = $userData['user_id'];
            $_SESSION['user_role'] = $userData['user_role'];
            $_SESSION['username'] = $username;
            return ['success' => true, 'message' => "Login successful."];
        }
        return ['success' => false, 'message' => "Invalid username or password."];
    }

    public function checkAccess($requiredRole) {
        if (!isset($_SESSION['user_role'])) return false;

        $hierarchy = ['Admin' => 3, 'Manager' => 2, 'Attendant' => 1];
        $userRole = $_SESSION['user_role'];

        return isset($hierarchy[$userRole]) && isset($hierarchy[$requiredRole]) 
               && $hierarchy[$userRole] >= $hierarchy[$requiredRole];
    }

    public function registerUser($username, $password, $role, $fullName) {
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => "Password must be at least 6 characters."];
        }
        if (!in_array($role, ['Admin', 'Manager', 'Attendant'])) {
            return ['success' => false, 'message' => "Invalid role."];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        if (!$hashedPassword) {
            return ['success' => false, 'message' => "Password hashing failed."];
        }

        $result = $this->userDAO->createUser($username, $hashedPassword, $role, $fullName);
        if ($result) {
            return ['success' => true, 'message' => "User created successfully."];
        } else {
            return ['success' => false, 'message' => "Username already exists."];
        }
    }

    public function updateUser($id, $fullName, $role) {
        if (!in_array($role, ['Admin', 'Manager', 'Attendant'])) {
            return ['success' => false, 'message' => "Invalid role."];
        }

        $currentUser = $this->userDAO->getUserById($id);
        if (!$currentUser) {
            return ['success' => false, 'message' => "User not found."];
        }

        // Prevent removing last admin
        if ($currentUser['user_role'] === 'Admin' && $role !== 'Admin') {
            $adminCount = $this->userDAO->getAdminCount();
            if ($adminCount <= 1) {
                return ['success' => false, 'message' => "Cannot remove the last Admin account."];
            }
        }

        $success = $this->userDAO->updateUser($id, $fullName, $role);
        if ($success) {
            $adminId = $_SESSION['user_id'] ?? 0;
            $adminName = $_SESSION['username'] ?? 'system';
            $desc = "Updated user '{$currentUser['username']}' (ID: {$id})";
            $this->auditLogDAO->logAction($adminId, $adminName, 'user_updated', $desc);
            return ['success' => true, 'message' => "User updated successfully."];
        }
        return ['success' => false, 'message' => "Update failed."];
    }

    public function deleteUser($id) {
        if ($id == ($_SESSION['user_id'] ?? 0)) {
            return ['success' => false, 'message' => "Cannot delete your own account."];
        }

        $user = $this->userDAO->getUserById($id);
        if (!$user) {
            return ['success' => false, 'message' => "User not found."];
        }

        if ($user['user_role'] === 'Admin') {
            $adminCount = $this->userDAO->getAdminCount();
            if ($adminCount <= 1) {
                return ['success' => false, 'message' => "Cannot delete the last Admin."];
            }
        }

        $success = $this->userDAO->deleteUser($id);
        if ($success) {
            $adminId = $_SESSION['user_id'] ?? 0;
            $adminName = $_SESSION['username'] ?? 'system';
            $desc = "Deleted user '{$user['username']}' (ID: {$id})";
            $this->auditLogDAO->logAction($adminId, $adminName, 'user_deleted', $desc);
            return ['success' => true, 'message' => "User deleted successfully."];
        }
        return ['success' => false, 'message' => "Delete failed."];
    }

    public function logout() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        $_SESSION = [];
    }

    // In SecurityService.php
public function logAction($action, $description = '') {
    if (!isset($_SESSION['user_id'])) return false;
    
    $auditLogDAO = new AuditLogDAO();
    return $auditLogDAO->logAction(
        $_SESSION['user_id'],
        $_SESSION['username'] ?? 'system',
        $action,
        $description
    );
}
}