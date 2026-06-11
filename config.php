<?php
session_start();

const APP_NAME = 'Sayog Connect';

$dbHost = '127.0.0.1';
$dbName = 'sayog_db2';
$dbUser = 'root';
$dbPass = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

function connectDatabase()
{
    global $dbHost, $dbName, $dbUser, $dbPass, $options;

    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass, $options);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, $options);

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `users` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `name` VARCHAR(100) NOT NULL,
              `email` VARCHAR(100) NOT NULL UNIQUE,
              `address` VARCHAR(255) NOT NULL,
              `phone` VARCHAR(20) NOT NULL,
              `password` VARCHAR(255) NOT NULL,
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `donations` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `donor_id` INT NOT NULL,
              `food_item` VARCHAR(100) NOT NULL,
              `quantity` VARCHAR(50) NOT NULL,
              `expiry_time` DATETIME NOT NULL,
              `pickup_address` VARCHAR(255) NOT NULL,
              `phone` VARCHAR(20) NOT NULL,
              `description` TEXT,
              `status` ENUM('available', 'requested', 'accepted', 'completed', 'cancelled') DEFAULT 'available',
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (`donor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `requests` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `donation_id` INT NOT NULL,
              `consumer_id` INT NOT NULL,
              `quantity_requested` VARCHAR(50) NOT NULL,
              `message` TEXT,
              `status` ENUM('pending', 'approved', 'rejected', 'completed', 'cancelled') DEFAULT 'pending',
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (`donation_id`) REFERENCES `donations`(`id`) ON DELETE CASCADE,
              FOREIGN KEY (`consumer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        return $pdo;
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
}

$pdo = connectDatabase();

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function currentUser()
{
    global $pdo;

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    return $stmt->fetch();
}

function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
