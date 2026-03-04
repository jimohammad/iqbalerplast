<?php

/**
 * Database Configuration
 * Edit these values to match your server setup
 */

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'u793102776_erp');
define('DB_USER', 'u793102776_javid6');
define('DB_PASS', 'Jimohammad168516850@$@');
define('DB_CHARSET', 'utf8mb4');

/**
 * PDO Database Connection Class
 * Single instance (Singleton) - only one connection open at a time
 */
class Database {
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => true,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error and show friendly message
            error_log("DB Connection Failed: " . $e->getMessage());
            die(json_encode([
                'success' => false,
                'message' => 'Database connection failed. Please contact your administrator.'
            ]));
        }
    }

    // Get the single instance
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get the PDO object
    public function getConnection(): PDO {
        return $this->pdo;
    }

    // Run a query and return statement
    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Fetch single row
    public function fetchOne(string $sql, array $params = []): array|false {
        return $this->query($sql, $params)->fetch();
    }

    // Fetch all rows
    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    // Insert and return last inserted ID
    public function insert(string $sql, array $params = []): string|false {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }

    // Update/Delete and return affected rows
    public function execute(string $sql, array $params = []): int {
        return $this->query($sql, $params)->rowCount();
    }

    // Begin transaction
    public function beginTransaction(): void {
        $this->pdo->beginTransaction();
    }

    // Commit transaction
    public function commit(): void {
        $this->pdo->commit();
    }

    // Rollback transaction
    public function rollback(): void {
        $this->pdo->rollBack();
    }

    // Prevent cloning
    private function __clone() {}
}
