<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'rental_mobil');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi Website
define('SITE_NAME', 'Rental Mobil Profesional');
define('SITE_URL', 'http://localhost/rental-mobil');
define('SITE_EMAIL', 'info@rentalmobil.com');
define('SITE_PHONE', '+62 19-9337-1188');
define('SITE_WHATSAPP', '+62 19-9337-1188');

// Konfigurasi Admin
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// Konfigurasi API
define('GEMINI_API_KEY', 'AIzaSyB9ML16A23yH88myE77p5CdZ3yoG0wEDQo');

// Konfigurasi WhatsApp
define('WHATSAPP_NUMBER', '6281993371188');
define('WHATSAPP_MESSAGE', 'Halo, saya tertarik untuk rental mobil');

// Konfigurasi Upload
define('UPLOAD_PATH', 'assets/images/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Konfigurasi Pagination
define('ITEMS_PER_PAGE', 10);

// Konfigurasi Environment
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development'); // development atau production
}

// Konfigurasi Timezone
date_default_timezone_set('Asia/Jakarta');

// Konfigurasi Error Reporting
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} elseif (ENVIRONMENT === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    // Default untuk environment lain
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Fungsi Helper
function getDbConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateSessionId() {
    return 'session_' . time() . '_' . bin2hex(random_bytes(8));
}

function sendWhatsAppMessage($phone, $message) {
    $url = 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    return $url;
}

function logError($message, $file = 'error.log') {
    $logFile = __DIR__ . '/logs/' . $file;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9+\-\s()]+$/', $phone);
}

function uploadFile($file, $targetDir = UPLOAD_PATH) {
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return false;
    }
    
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, ALLOWED_EXTENSIONS)) {
        return false;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    $fileName = uniqid() . '.' . $fileExtension;
    $targetPath = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $fileName;
    }
    
    return false;
}

function getCarTypes() {
    return [
        'mpv' => 'MPV',
        'sedan' => 'Sedan',
        'suv' => 'SUV',
        'hatchback' => 'Hatchback'
    ];
}

function getBookingStatuses() {
    return [
        'pending' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan'
    ];
}

function getCarStatuses() {
    return [
        'tersedia' => 'Tersedia',
        'tidak_tersedia' => 'Tidak Tersedia'
    ];
}

// Konfigurasi CORS untuk API
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    http_response_code(200);
    exit();
}

// Set CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Konfigurasi Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi Timezone
if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set('Asia/Jakarta');
}
?>
