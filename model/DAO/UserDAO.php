<?php

class UserDAO {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }

    public function authenticate($username, $password) {
        $stmt = $this->db->prepare("SELECT user_id, user_role, password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return [
                'user_id' => $user['user_id'],
                'user_role' => $user['user_role']
            ];
        }
        return false;
    }

    public function createUser($username, $passwordHash, $role, $fullName) {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, password_hash, user_role, full_name, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        try {
            return $stmt->execute([$username, $passwordHash, $role, $fullName]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                return false;
            }
            throw $e;
        }
    }

    public function getAllUsers() {
        $stmt = $this->db->query("SELECT user_id, username, full_name, user_role, created_at FROM users ORDER BY user_id");
        return $stmt->fetchAll();
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT user_id, username, full_name, user_role FROM users WHERE user_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateUser($id, $fullName, $role) {
        $stmt = $this->db->prepare("UPDATE users SET full_name = ?, user_role = ? WHERE user_id = ?");
        return $stmt->execute([$fullName, $role, $id]);
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE user_id = ?");
        return $stmt->execute([$id]);
    }

    public function getAdminCount() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE user_role = 'Admin'");
        return (int) $stmt->fetchColumn();
    }
}