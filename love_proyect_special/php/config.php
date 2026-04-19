<?php
// Amor Eterno - Configuration File
// Database and application settings

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'amor_eterno');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Amor Eterno');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Creado con amor');
define('APP_DESCRIPTION', 'Una experiencia web romántica única');

// File Upload Settings
define('UPLOAD_DIR', '../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Security Settings
define('SECRET_KEY', 'amor_eterno_secret_key_2024');
define('SESSION_LIFETIME', 86400); // 24 hours
define('CSRF_TOKEN_LENGTH', 32);

// API Settings
define('API_BASE_URL', '/api/');
define('CORS_ALLOWED_ORIGINS', ['http://localhost', 'http://127.0.0.1']);

// Email Settings (for future features)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('EMAIL_FROM', 'amor@eterno.com');

// Love Messages Configuration
define('DEFAULT_MESSAGES', [
    'love' => [
        'Eres mi razón de ser',
        'Mi amor por ti es infinito',
        'Cada día te amo más',
        'Eres mi sueño hecho realidad'
    ],
    'gratitude' => [
        'Gracias por existir',
        'Gracias por elegirme',
        'Gracias por tu amor',
        'Gracias por ser tú'
    ],
    'promise' => [
        'Siempre estaré a tu lado',
        'Te prometo mi amor eterno',
        'Juntos para siempre',
        'Mi compromiso es contigo'
    ],
    'dream' => [
        'Sueño con nuestro futuro',
        'Imaginemos juntos',
        'Nuestros sueños se harán realidad',
        'Construyamos nuestro mañana'
    ]
]);

// Memory Categories
define('MEMORY_CATEGORIES', [
    'first_date' => 'Primera cita',
    'anniversary' => 'Aniversario',
    'special_moment' => 'Momento especial',
    'milestone' => 'Hito importante',
    'surprise' => 'Sorpresa',
    'other' => 'Otro'
]);

// Surprise Types
define('SURPRISE_TYPES', [
    'message' => 'Mensaje especial',
    'poem' => 'Poema personalizado',
    'memory' => 'Recuerdo compartido',
    'promise' => 'Promesa de amor',
    'future' => 'Visión del futuro'
]);

// Error Messages
define('ERROR_MESSAGES', [
    'db_connection' => 'Error de conexión a la base de datos',
    'file_upload' => 'Error al subir el archivo',
    'invalid_file' => 'Tipo de archivo no permitido',
    'file_too_large' => 'El archivo es demasiado grande',
    'missing_data' => 'Faltan datos requeridos',
    'invalid_request' => 'Solicitud inválida',
    'unauthorized' => 'Acceso no autorizado'
]);

// Success Messages
define('SUCCESS_MESSAGES', [
    'message_saved' => 'Mensaje guardado con éxito 💌',
    'photo_uploaded' => 'Foto subida correctamente 📸',
    'memory_saved' => 'Recuerdo guardado 💭',
    'data_loaded' => 'Datos cargados exitosamente',
    'settings_updated' => 'Configuración actualizada ⚙️'
]);

// Time Zone
date_default_timezone_set('America/Lima');

// Error Reporting (development only)
if (defined('DEVELOPMENT') && DEVELOPMENT) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Autoload classes
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/classes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Helper Functions
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function formatDate($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

function createSlug($string) {
    $string = preg_replace('/[^\p{L}\p{N}\s]/u', '', $string);
    $string = preg_replace('/\s+/', '-', $string);
    return strtolower(trim($string, '-'));
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function logActivity($action, $details = '') {
    $logFile = __DIR__ . '/../logs/activity.log';
    $logDir = dirname($logFile);

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $logEntry = "[$timestamp] [$ip] [$userAgent] $action: $details" . PHP_EOL;

    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generateToken(CSRF_TOKEN_LENGTH);
    }
    return $_SESSION['csrf_token'];
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id(true);
}

// Set session parameters
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);

// CORS headers
if (isset($_SERVER['HTTP_ORIGIN'])) {
    if (in_array($_SERVER['HTTP_ORIGIN'], CORS_ALLOWED_ORIGINS)) {
        header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    }
}
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 86400');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

?>