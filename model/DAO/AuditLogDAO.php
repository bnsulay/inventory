<?php

class AuditLogDAO {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }

    public function logAction($userId, $username, $action, $description) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
        $stmt = $this->db->prepare("
            INSERT INTO audit_logs (user_id, username, action, description, ip_address, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$userId, $username, $action, $description, $ip]);
    }

    public function getAllLogs($limit = 100) {
        $stmt = $this->db->prepare("
            SELECT username, action, description, ip_address, created_at
            FROM audit_logs
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getTotalLogCount() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM audit_logs");
        return (int) $stmt->fetchColumn();
    }
}