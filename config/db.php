<?php
/**
 * Database configuration file for BSK School
 * This file contains database connection settings
 */
 Database configuration
class Database {
     Database credentials
    private $host = 'localhost';
    private $database_name = 'bsk_school';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    public $connection;
    /**
     * Get database connection
     */
    public function getConnection() {
        $this->connection = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->database_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->connection;
    }
}
/**
 * Simple function to get database connection
 * Usage: $db = getDbConnection();
 */
function getDbConnection() {
    $database = new Database();
    return $database->getConnection();
}
/**
 * Configuration settings
 */
define('SITE_NAME', 'BSK School');
define('SITE_URL', 'http:localhost/bsk/BSK/');
define('ADMIN_EMAIL', 'admin@bskschool.edu');
 Timezone setting
date_default_timezone_set('Africa/Kampala');
 Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
/**
 * Security settings
 */
 Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
 CSRF Token generation
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
 Verify CSRF Token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
/**
 * Utility functions
 */
 Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
 Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
 Validate phone number
function isValidPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[0-9]{10,15}$/', $phone);
}
 Generate random password
function generatePassword($length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $password;
}
 Log activity
function logActivity($activity, $user_id = null) {
    try {
        $db = getDbConnection();
        $query = "INSERT INTO activity_logs (activity, user_id, ip_address, user_agent, created_at) 
                  VALUES (:activity, :user_id, :ip_address, :user_agent, NOW())";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':activity', $activity);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':ip_address', $_SERVER['REMOTE_ADDR']);
        $stmt->bindParam(':user_agent', $_SERVER['HTTP_USER_AGENT']);
        return $stmt->execute();
    } catch(Exception $e) {
         Log error to file instead of displaying
        error_log("Database logging error: " . $e->getMessage());
        return false;
    }
}
 Send email function (basic setup - you can integrate with proper email service)
function sendEmail($to, $subject, $message, $from = null) {
    if ($from === null) {
        $from = ADMIN_EMAIL;
    }
    $headers = "From: " . $from . "\r\n";
    $headers .= "Reply-To: " . $from . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    return mail($to, $subject, $message, $headers);
}
 File upload handler
function handleFileUpload($file, $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 5242880) {  5MB default
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid parameters.');
    }
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException('No file sent.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('Exceeded filesize limit.');
        default:
            throw new RuntimeException('Unknown errors.');
    }
    if ($file['size'] > $max_size) {
        throw new RuntimeException('Exceeded filesize limit.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    $allowed_mimes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'pdf' => 'application/pdf'
    ];
    $ext = array_search($mime_type, $allowed_mimes, true);
    if (false === $ext || !in_array($ext, $allowed_types)) {
        throw new RuntimeException('Invalid file format.');
    }
    return $ext;
}
 Create upload directory if it doesn't exist
function createUploadDirectory($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}
/**
 * Application settings
 */
$app_settings = [
    'school_name' => 'BSK School',
    'school_address' => '123 Education Avenue, Kampala, Uganda',
    'school_phone' => '+256 700 000 000',
    'school_email' => 'info@bskschool.edu',
    'academic_year' => '2025-2026',
    'terms_per_year' => 3,
    'default_language' => 'en',
    'timezone' => 'Africa/Kampala'
];
/**
 * Error handling
 */
function handleDatabaseError($e) {
     Log the error
    error_log("Database Error: " . $e->getMessage());
     Don't show database errors to users in production
    if (ini_get('display_errors')) {
        echo "Database Error: " . $e->getMessage();
    } else {
        echo "An error occurred. Please try again later.";
    }
}
/**
 * Session management
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'students/login.php');
        exit();
    }
}
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . 'index.php');
        exit();
    }
}
/**
 * Auto-create database tables if they don't exist
 * This is for development purposes - in production, you should handle this differently
 */
function createDatabaseTables() {
    try {
        $db = getDbConnection();
         Users table
        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            phone VARCHAR(20),
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
         Activity logs table
        $db->exec("CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            activity TEXT NOT NULL,
            user_id INT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )");
         Applications table
        $db->exec("CREATE TABLE IF NOT EXISTS applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            date_of_birth DATE NOT NULL,
            gender ENUM('male', 'female', 'other') NOT NULL,
            grade VARCHAR(20) NOT NULL,
            parent_name VARCHAR(100) NOT NULL,
            relationship VARCHAR(50) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(100) NOT NULL,
            address TEXT NOT NULL,
            previous_school VARCHAR(100),
            last_grade VARCHAR(20),
            transfer_reason TEXT,
            special_needs TEXT,
            interests TEXT,
            hear_about VARCHAR(50),
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
         Contact messages table
        $db->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            subject VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            newsletter BOOLEAN DEFAULT FALSE,
            status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
    } catch(Exception $e) {
        handleDatabaseError($e);
    }
}
 Uncomment the line below to auto-create tables (for development only)
 createDatabaseTables();
?>
