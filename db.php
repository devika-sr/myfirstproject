<?php
require_once __DIR__ . '/config.php';

try {
    // 1. Connect to MySQL server first (without database name)
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // 2. Create database if it does not exist
    $dbNameEscaped = "`" . str_replace("`", "``", DB_NAME) . "`";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbNameEscaped CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // 3. Connect to the specific database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // 4. Create the contacts table if it does not exist
    $tableQuery = "
        CREATE TABLE IF NOT EXISTS `contacts` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `house_name` VARCHAR(255) NULL,
            `address` TEXT NULL,
            `place` VARCHAR(255) NULL,
            `phone_number` VARCHAR(50) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($tableQuery);

} catch (PDOException $e) {
    // Return a JSON error message or print a clean error page depending on how the file is accessed
    if (defined('API_REQUEST') && API_REQUEST === true) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Database connection failed: ' . $e->getMessage()
        ]);
        exit;
    } else {
        die("Database connection failed. Please ensure MySQL is running in XAMPP and configuration in config.php is correct.<br>Error: " . htmlspecialchars($e->getMessage()));
    }
}
?>
