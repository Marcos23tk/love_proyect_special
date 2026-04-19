<?php
// Amor Eterno - API Handler
// Main API endpoint for handling AJAX requests

require_once 'config.php';
require_once 'Database.php';

header('Content-Type: application/json; charset=utf-8');

// Only allow AJAX requests
if (!isAjaxRequest()) {
    jsonResponse(['error' => 'Acceso no autorizado'], 403);
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

$db = Database::getInstance();

// Route requests based on action
switch ($action) {
    case 'save_message':
        handleSaveMessage($db);
        break;

    case 'get_messages':
        handleGetMessages($db);
        break;

    case 'upload_photo':
        handleUploadPhoto($db);
        break;

    case 'get_photos':
        handleGetPhotos($db);
        break;

    case 'save_memory':
        handleSaveMemory($db);
        break;

    case 'get_memories':
        handleGetMemories($db);
        break;

    case 'get_stats':
        handleGetStats($db);
        break;

    case 'update_settings':
        handleUpdateSettings($db);
        break;

    case 'get_settings':
        handleGetSettings($db);
        break;

    case 'reveal_surprise':
        handleRevealSurprise($db);
        break;

    case 'backup_data':
        handleBackupData($db);
        break;

    default:
        jsonResponse(['error' => 'Acción no válida'], 400);
}

function handleSaveMessage($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['title']) || !isset($data['content'])) {
        jsonResponse(['error' => ERROR_MESSAGES['missing_data']], 400);
    }

    $result = $db->saveMessage($data);

    if (isset($result['error'])) {
        jsonResponse(['error' => $result['error']], 500);
    }

    jsonResponse($result);
}

function handleGetMessages($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $limit = (int)($_GET['limit'] ?? 50);
    $offset = (int)($_GET['offset'] ?? 0);

    $messages = $db->getMessages($limit, $offset);

    // Format messages for frontend
    $formattedMessages = array_map(function($message) {
        return [
            'id' => $message['id'],
            'title' => $message['title'],
            'content' => $message['content'],
            'type' => $message['type'],
            'date' => formatDate($message['created_at']),
            'isFavorite' => (bool)$message['is_favorite'],
            'mood' => $message['mood']
        ];
    }, $messages);

    jsonResponse(['messages' => $formattedMessages]);
}

function handleUploadPhoto($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    if (!isset($_FILES['photo'])) {
        jsonResponse(['error' => ERROR_MESSAGES['missing_data']], 400);
    }

    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? 'general');

    $result = $db->savePhoto($_FILES['photo'], $description, $category);

    if (isset($result['error'])) {
        jsonResponse(['error' => $result['error']], 400);
    }

    jsonResponse($result);
}

function handleGetPhotos($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $category = $_GET['category'] ?? null;
    $limit = (int)($_GET['limit'] ?? 20);

    $photos = $db->getPhotos($category, $limit);

    // Format photos for frontend
    $formattedPhotos = array_map(function($photo) {
        return [
            'id' => $photo['id'],
            'filename' => $photo['filename'],
            'originalName' => $photo['original_name'],
            'url' => '/uploads/' . $photo['filename'],
            'size' => $photo['file_size'],
            'description' => $photo['description'],
            'category' => $photo['category'],
            'date' => formatDate($photo['created_at']),
            'isFavorite' => (bool)$photo['is_favorite']
        ];
    }, $photos);

    jsonResponse(['photos' => $formattedPhotos]);
}

function handleSaveMemory($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['date']) || !isset($data['title']) || !isset($data['description'])) {
        jsonResponse(['error' => ERROR_MESSAGES['missing_data']], 400);
    }

    $result = $db->saveMemory($data);

    if (isset($result['error'])) {
        jsonResponse(['error' => $result['error']], 500);
    }

    jsonResponse($result);
}

function handleGetMemories($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $limit = (int)($_GET['limit'] ?? 20);

    $memories = $db->getMemories($limit);

    // Format memories for frontend
    $formattedMemories = array_map(function($memory) {
        return [
            'id' => $memory['id'],
            'date' => $memory['date'],
            'title' => $memory['title'],
            'description' => $memory['description'],
            'category' => $memory['category'],
            'location' => $memory['location'],
            'withWhom' => $memory['with_whom'],
            'emotions' => $memory['emotions'],
            'photos' => $memory['photos'],
            'createdAt' => formatDate($memory['created_at']),
            'isFavorite' => (bool)$memory['is_favorite']
        ];
    }, $memories);

    jsonResponse(['memories' => $formattedMemories]);
}

function handleGetStats($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $stats = $db->getStats();

    jsonResponse(['stats' => $stats]);
}

function handleUpdateSettings($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        jsonResponse(['error' => ERROR_MESSAGES['missing_data']], 400);
    }

    $results = [];
    foreach ($data as $key => $value) {
        $result = $db->setSetting($key, $value);
        if (isset($result['error'])) {
            $results[$key] = ['error' => $result['error']];
        } else {
            $results[$key] = ['success' => true];
        }
    }

    jsonResponse(['results' => $results]);
}

function handleGetSettings($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $settings = [];

    // Get all settings
    $connection = $db->getConnection();
    $stmt = $connection->query("SELECT setting_key, setting_value FROM settings");
    $allSettings = $stmt->fetchAll();

    foreach ($allSettings as $setting) {
        $settings[$setting['setting_key']] = $setting['setting_value'];
    }

    jsonResponse(['settings' => $settings]);
}

function handleRevealSurprise($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    // Get stats for surprise content
    $stats = $db->getStats();

    // Get a random favorite message
    $connection = $db->getConnection();
    $stmt = $connection->prepare("SELECT title, content FROM messages WHERE is_favorite = 1 ORDER BY RAND() LIMIT 1");
    $stmt->execute();
    $favoriteMessage = $stmt->fetch();

    // Get latest memory
    $stmt = $connection->prepare("SELECT title, description FROM memories ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $latestMemory = $stmt->fetch();

    $surprise = [
        'type' => 'special_message',
        'title' => 'Tu Sorpresa Especial 💝',
        'content' => generateSurpriseContent($stats, $favoriteMessage, $latestMemory),
        'stats' => $stats,
        'timestamp' => date('Y-m-d H:i:s')
    ];

    jsonResponse(['surprise' => $surprise]);
}

function handleBackupData($db) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método no permitido'], 405);
    }

    $result = $db->backupDatabase();

    if (isset($result['error'])) {
        jsonResponse(['error' => $result['error']], 500);
    }

    jsonResponse($result);
}

function generateSurpriseContent($stats, $favoriteMessage, $latestMemory) {
    $content = "<div class='surprise-content'>";
    $content .= "<h3>¡Felicidades! Has descubierto tu sorpresa especial 💫</h3>";

    $content .= "<div class='surprise-stats'>";
    $content .= "<h4>Tu viaje de amor en números:</h4>";
    $content .= "<ul>";
    $content .= "<li><strong>{$stats['messages']}</strong> mensajes de amor enviados 💌</li>";
    $content .= "<li><strong>{$stats['photos']}</strong> fotos que capturan nuestros momentos 📸</li>";
    $content .= "<li><strong>{$stats['memories']}</strong> recuerdos guardados en tu corazón 💭</li>";
    $content .= "<li><strong>" . ($stats['favorite_messages'] + $stats['favorite_photos'] + $stats['favorite_memories']) . "</strong> momentos marcados como favoritos ⭐</li>";
    $content .= "</ul>";
    $content .= "</div>";

    if ($favoriteMessage) {
        $content .= "<div class='surprise-message'>";
        $content .= "<h4>Tu mensaje favorito:</h4>";
        $content .= "<blockquote>";
        $content .= "<strong>{$favoriteMessage['title']}</strong><br>";
        $content .= "{$favoriteMessage['content']}";
        $content .= "</blockquote>";
        $content .= "</div>";
    }

    if ($latestMemory) {
        $content .= "<div class='surprise-memory'>";
        $content .= "<h4>Tu recuerdo más reciente:</h4>";
        $content .= "<blockquote>";
        $content .= "<strong>{$latestMemory['title']}</strong><br>";
        $content .= "{$latestMemory['description']}";
        $content .= "</blockquote>";
        $content .= "</div>";
    }

    $content .= "<div class='surprise-poem'>";
    $content .= "<h4>Un poema para ti:</h4>";
    $content .= "<div class='poem'>";
    $content .= "En cada latido de mi corazón,<br>";
    $content .= "tu nombre resuena como una canción.<br>";
    $content .= "Eres mi luz en la oscuridad,<br>";
    $content .= "mi amor eterno, mi felicidad.<br><br>";
    $content .= "Gracias por existir,<br>";
    $content .= "por ser quien eres,<br>";
    $content .= "por elegir amarme cada día.<br><br>";
    $content .= "Te amo más de lo que las palabras pueden decir,<br>";
    $content .= "y mi amor por ti nunca dejará de crecer. 💖";
    $content .= "</div>";
    $content .= "</div>";

    $content .= "<div class='surprise-actions'>";
    $content .= "<button onclick='LoveApp.createHeartRain()' class='btn btn-special'>¡Más corazones! ❤️</button>";
    $content .= "<button onclick='LoveApp.createSparkles(document.querySelector(\".surprise-content\"))' class='btn btn-primary'>Magia ✨</button>";
    $content .= "</div>";

    $content .= "</div>";

    return $content;
}
?>