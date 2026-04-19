<?php
// Amor Eterno - Utilities
// Helper functions for file handling, validation, and common operations

require_once 'config.php';

// File handling utilities
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

function getFileMimeType($filename) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $filename);
    finfo_close($finfo);
    return $mime;
}

function generateUniqueFilename($originalName, $prefix = '') {
    $extension = getFileExtension($originalName);
    $timestamp = date('Y-m-d_H-i-s');
    $random = substr(md5(uniqid(mt_rand(), true)), 0, 8);

    return $prefix . $timestamp . '_' . $random . '.' . $extension;
}

function createThumbnail($sourcePath, $destPath, $maxWidth = 300, $maxHeight = 300) {
    $imageInfo = getimagesize($sourcePath);
    if (!$imageInfo) {
        return false;
    }

    $width = $imageInfo[0];
    $height = $imageInfo[1];
    $mime = $imageInfo['mime'];

    // Calculate new dimensions
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = round($width * $ratio);
    $newHeight = round($height * $ratio);

    // Create image resource based on type
    switch ($mime) {
        case 'image/jpeg':
            $source = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $source = imagecreatefrompng($sourcePath);
            break;
        case 'image/gif':
            $source = imagecreatefromgif($sourcePath);
            break;
        default:
            return false;
    }

    if (!$source) {
        return false;
    }

    // Create new image
    $thumbnail = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve transparency for PNG
    if ($mime === 'image/png') {
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
        imagefill($thumbnail, 0, 0, $transparent);
    }

    // Resize image
    imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Save thumbnail
    $success = false;
    switch ($mime) {
        case 'image/jpeg':
            $success = imagejpeg($thumbnail, $destPath, 90);
            break;
        case 'image/png':
            $success = imagepng($thumbnail, $destPath, 9);
            break;
        case 'image/gif':
            $success = imagegif($thumbnail, $destPath);
            break;
    }

    // Clean up memory
    imagedestroy($source);
    imagedestroy($thumbnail);

    return $success;
}

function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);

    return round($bytes, 2) . ' ' . $units[$pow];
}

// Validation utilities
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function validateImageFile($file) {
    // Check if file is uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }

    // Check file extension
    $extension = getFileExtension($file['name']);
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return false;
    }

    // Check MIME type
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $mime = getFileMimeType($file['tmp_name']);
    if (!in_array($mime, $allowedMimes)) {
        return false;
    }

    return true;
}

function sanitizeFilename($filename) {
    // Remove any path information
    $filename = basename($filename);

    // Replace spaces with underscores
    $filename = str_replace(' ', '_', $filename);

    // Remove special characters except letters, numbers, dots, underscores, and hyphens
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);

    return $filename;
}

// Text processing utilities
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }

    return substr($text, 0, $length - strlen($suffix)) . $suffix;
}

function slugify($text) {
    // Convert to lowercase
    $text = strtolower($text);

    // Replace spaces with hyphens
    $text = str_replace(' ', '-', $text);

    // Remove special characters
    $text = preg_replace('/[^a-z0-9-]/', '', $text);

    // Remove multiple consecutive hyphens
    $text = preg_replace('/-+/', '-', $text);

    // Remove leading/trailing hyphens
    $text = trim($text, '-');

    return $text;
}

function highlightKeywords($text, $keywords) {
    if (empty($keywords)) {
        return $text;
    }

    $keywords = is_array($keywords) ? $keywords : [$keywords];

    foreach ($keywords as $keyword) {
        $text = preg_replace(
            '/(' . preg_quote($keyword, '/') . ')/i',
            '<mark>$1</mark>',
            $text
        );
    }

    return $text;
}

// Date and time utilities
function formatDate($date, $format = 'd/m/Y H:i') {
    try {
        $dateTime = new DateTime($date);
        return $dateTime->format($format);
    } catch (Exception $e) {
        return $date;
    }
}

function timeAgo($datetime) {
    try {
        $now = new DateTime();
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        if ($diff->y > 0) {
            return $diff->y . ' año' . ($diff->y > 1 ? 's' : '') . ' atrás';
        }
        if ($diff->m > 0) {
            return $diff->m . ' mes' . ($diff->m > 1 ? 'es' : '') . ' atrás';
        }
        if ($diff->d > 0) {
            return $diff->d . ' día' . ($diff->d > 1 ? 's' : '') . ' atrás';
        }
        if ($diff->h > 0) {
            return $diff->h . ' hora' . ($diff->h > 1 ? 's' : '') . ' atrás';
        }
        if ($diff->i > 0) {
            return $diff->i . ' minuto' . ($diff->i > 1 ? 's' : '') . ' atrás';
        }

        return 'Hace un momento';
    } catch (Exception $e) {
        return $datetime;
    }
}

function getRelativeDate($date) {
    $timestamp = strtotime($date);
    $now = time();
    $diff = $now - $timestamp;

    if ($diff < 60) {
        return 'Ahora mismo';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "Hace $minutes minuto" . ($minutes > 1 ? 's' : '');
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Hace $hours hora" . ($hours > 1 ? 's' : '');
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Hace $days día" . ($days > 1 ? 's' : '');
    } else {
        return formatDate($date, 'd/m/Y');
    }
}

// Array utilities
function arrayToCsv($array, $filename = 'export.csv') {
    if (empty($array)) {
        return false;
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');

    // Write headers
    if (isset($array[0])) {
        fputcsv($output, array_keys($array[0]));
    }

    // Write data
    foreach ($array as $row) {
        fputcsv($output, $row);
    }

    fclose($output);
    return true;
}

function groupBy($array, $key) {
    $grouped = [];

    foreach ($array as $item) {
        $groupKey = $item[$key] ?? 'other';
        if (!isset($grouped[$groupKey])) {
            $grouped[$groupKey] = [];
        }
        $grouped[$groupKey][] = $item;
    }

    return $grouped;
}

// Security utilities
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost' => 4,
        'threads' => 3
    ]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generateToken();
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Response utilities
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function redirect($url, $statusCode = 302) {
    header('Location: ' . $url, true, $statusCode);
    exit;
}

// Debug utilities
function debugLog($message, $data = null) {
    if (DEBUG_MODE) {
        $logMessage = '[' . date('Y-m-d H:i:s') . '] ' . $message;
        if ($data !== null) {
            $logMessage .= ': ' . json_encode($data, JSON_UNESCAPED_UNICODE);
        }
        error_log($logMessage . PHP_EOL, 3, LOG_FILE);
    }
}

function dump($var, $label = '') {
    if (DEBUG_MODE) {
        echo '<pre>';
        if ($label) {
            echo "<strong>$label:</strong><br>";
        }
        var_dump($var);
        echo '</pre>';
    }
}

// Performance utilities
function startTimer() {
    return microtime(true);
}

function endTimer($start, $label = '') {
    $end = microtime(true);
    $time = round(($end - $start) * 1000, 2);
    debugLog("Timer $label: {$time}ms");
    return $time;
}

// Memory usage utilities
function getMemoryUsage() {
    return [
        'current' => memory_get_usage(true),
        'peak' => memory_get_peak_usage(true),
        'limit' => ini_get('memory_limit')
    ];
}

// Love-themed utilities
function getRandomLoveQuote() {
    $quotes = [
        "El amor es la fuerza más poderosa del universo.",
        "Cada día a tu lado es un regalo del cielo.",
        "Tu sonrisa ilumina mi mundo entero.",
        "Eres mi razón de ser, mi amor eterno.",
        "Contigo, cada momento es mágico.",
        "Mi corazón late solo por ti.",
        "Eres la melodía de mi vida.",
        "Tu amor me hace ser mejor cada día.",
        "Juntos somos invencibles.",
        "Te amo más de lo que las palabras pueden expresar."
    ];

    return $quotes[array_rand($quotes)];
}

function getRandomEmoji() {
    $emojis = ['💖', '💕', '💗', '💓', '💞', '💘', '💝', '💟', '❤️', '💌', '🌹', '🌸', '🌺', '🌻', '🌷', '🌼', '💐', '🌟', '✨', '⭐'];
    return $emojis[array_rand($emojis)];
}

function generateLoveMessage($type = 'general') {
    $messages = [
        'general' => [
            "Cada momento contigo es un tesoro invaluable.",
            "Tu amor ilumina cada rincón de mi vida.",
            "Eres mi sol en los días nublados.",
            "Contigo, el mundo es un lugar mejor."
        ],
        'gratitude' => [
            "Gracias por ser quien eres, mi amor.",
            "Agradezco cada día que paso a tu lado.",
            "Tu presencia en mi vida es mi mayor bendición.",
            "Gracias por amarme como lo haces."
        ],
        'promise' => [
            "Te prometo amarte por siempre.",
            "Mi compromiso contigo es eterno.",
            "Siempre estaré a tu lado, pase lo que pase.",
            "Te juro lealtad y amor incondicional."
        ],
        'dream' => [
            "Sueño con un futuro lleno de amor contigo.",
            "Nuestros sueños juntos se harán realidad.",
            "Imaginamos un mañana perfecto juntos.",
            "Nuestras metas se cumplen cuando estamos juntos."
        ]
    ];

    $typeMessages = $messages[$type] ?? $messages['general'];
    return $typeMessages[array_rand($typeMessages)];
}
?>