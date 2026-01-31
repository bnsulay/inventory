<?php
// init.php - Bootstrap file
require_once ROOT_PATH . 'error_handler.php';
// Session timeout (30 minutes)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: index.php?controller=User&action=login&message=" . urlencode("Session expired. Please log in again."));
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Prevent direct access
if (!defined('ROOT_PATH')) {
    exit('Direct access not allowed.');
}

// Session start (only once)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload classes (PSR-4 style for simplicity)
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = ROOT_PATH . 'model/';
    
    // Handle Service classes
    if (strpos($class, 'Service') !== false) {
        $base_dir = ROOT_PATH . 'model/Services/';
    }
    // Handle DAO classes
    elseif (strpos($class, 'DAO') !== false) {
        $base_dir = ROOT_PATH . 'model/DAO/';
    }
    // Handle Controllers
    elseif (strpos($class, 'Controller') !== false) {
        $base_dir = ROOT_PATH . 'controllers/';
    }

    $file = $base_dir . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Database singleton (simple version)
class DB {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $host = '127.0.0.1';
        $db = 'inventory';
        $user = 'root';      // Change in production!
        $pass = '';          // Change in production!
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            $this->connection = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
    
}