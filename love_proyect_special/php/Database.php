<?php
// Amor Eterno - Database Class
// Handles all database operations

require_once 'config.php';

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);

            // Create tables if they don't exist
            $this->createTables();

        } catch (PDOException $e) {
            logActivity('Database Connection Error', $e->getMessage());
            jsonResponse(['error' => ERROR_MESSAGES['db_connection']], 500);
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

    private function createTables() {
        $tables = [
            // Messages table
            "CREATE TABLE IF NOT EXISTS messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                content TEXT NOT NULL,
                type ENUM('love', 'gratitude', 'promise', 'dream') DEFAULT 'love',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                is_favorite BOOLEAN DEFAULT FALSE,
                mood VARCHAR(50) DEFAULT 'happy'
            )",

            // Photos table
            "CREATE TABLE IF NOT EXISTS photos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                filename VARCHAR(255) NOT NULL,
                original_name VARCHAR(255) NOT NULL,
                file_path VARCHAR(500) NOT NULL,
                file_size INT NOT NULL,
                mime_type VARCHAR(100) NOT NULL,
                description TEXT,
                category VARCHAR(50) DEFAULT 'general',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_favorite BOOLEAN DEFAULT FALSE
            )",

            // Memories table
            "CREATE TABLE IF NOT EXISTS memories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                date DATE NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                category VARCHAR(50) DEFAULT 'other',
                location VARCHAR(255),
                with_whom VARCHAR(255),
                emotions TEXT,
                photos JSON,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                is_favorite BOOLEAN DEFAULT FALSE
            )",

            // Settings table
            "CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",

            // Activity log table
            "CREATE TABLE IF NOT EXISTS activity_log (
                id INT AUTO_INCREMENT PRIMARY KEY,
                action VARCHAR(100) NOT NULL,
                details TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        ];

        foreach ($tables as $table) {
            try {
                $this->connection->exec($table);
            } catch (PDOException $e) {
                logActivity('Table Creation Error', $e->getMessage());
            }
        }

        // Insert default settings
        $this->insertDefaultSettings();
    }

    private function insertDefaultSettings() {
        $defaultSettings = [
            ['app_name', APP_NAME],
            ['app_version', APP_VERSION],
            ['theme_color', '#ff1493'],
            ['background_music', 'true'],
            ['animations_enabled', 'true'],
            ['auto_save', 'true'],
            ['language', 'es'],
            ['timezone', 'America/Lima']
        ];

        $stmt = $this->connection->prepare("
            INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)
        ");

        foreach ($defaultSettings as $setting) {
            $stmt->execute($setting);
        }
    }

    // Messages methods
    public function saveMessage($data) {
        try {
            $stmt = $this->connection->prepare("
                INSERT INTO messages (title, content, type, mood)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                sanitize($data['title']),
                sanitize($data['content']),
                $data['type'] ?? 'love',
                $data['mood'] ?? 'happy'
            ]);

            $messageId = $this->connection->lastInsertId();

            logActivity('Message Saved', "ID: $messageId, Type: {$data['type']}");

            return ['success' => true, 'id' => $messageId, 'message' => SUCCESS_MESSAGES['message_saved']];

        } catch (PDOException $e) {
            logActivity('Message Save Error', $e->getMessage());
            return ['error' => 'Error al guardar el mensaje'];
        }
    }

    public function getMessages($limit = 50, $offset = 0) {
        try {
            $stmt = $this->connection->prepare("
                SELECT * FROM messages
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?
            ");

            $stmt->execute([$limit, $offset]);
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            logActivity('Messages Fetch Error', $e->getMessage());
            return [];
        }
    }

    public function getMessageById($id) {
        try {
            $stmt = $this->connection->prepare("SELECT * FROM messages WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();

        } catch (PDOException $e) {
            logActivity('Message Fetch Error', $e->getMessage());
            return null;
        }
    }

    // Photos methods
    public function savePhoto($fileData, $description = '', $category = 'general') {
        try {
            // Validate file
            if (!in_array(getFileExtension($fileData['name']), ALLOWED_EXTENSIONS)) {
                return ['error' => ERROR_MESSAGES['invalid_file']];
            }

            if ($fileData['size'] > MAX_FILE_SIZE) {
                return ['error' => ERROR_MESSAGES['file_too_large']];
            }

            // Create upload directory if it doesn't exist
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }

            // Generate unique filename
            $filename = uniqid('photo_') . '.' . getFileExtension($fileData['name']);
            $filepath = UPLOAD_DIR . $filename;

            // Move uploaded file
            if (move_uploaded_file($fileData['tmp_name'], $filepath)) {
                $stmt = $this->connection->prepare("
                    INSERT INTO photos (filename, original_name, file_path, file_size, mime_type, description, category)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $filename,
                    sanitize($fileData['name']),
                    $filepath,
                    $fileData['size'],
                    $fileData['type'],
                    sanitize($description),
                    $category
                ]);

                $photoId = $this->connection->lastInsertId();

                logActivity('Photo Uploaded', "ID: $photoId, Filename: $filename");

                return [
                    'success' => true,
                    'id' => $photoId,
                    'filename' => $filename,
                    'path' => $filepath,
                    'message' => SUCCESS_MESSAGES['photo_uploaded']
                ];
            } else {
                return ['error' => ERROR_MESSAGES['file_upload']];
            }

        } catch (PDOException $e) {
            logActivity('Photo Save Error', $e->getMessage());
            return ['error' => 'Error al guardar la foto'];
        }
    }

    public function getPhotos($category = null, $limit = 20) {
        try {
            $sql = "SELECT * FROM photos";
            $params = [];

            if ($category) {
                $sql .= " WHERE category = ?";
                $params[] = $category;
            }

            $sql .= " ORDER BY created_at DESC LIMIT ?";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute(array_merge($params, [$limit]));

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            logActivity('Photos Fetch Error', $e->getMessage());
            return [];
        }
    }

    // Memories methods
    public function saveMemory($data) {
        try {
            $stmt = $this->connection->prepare("
                INSERT INTO memories (date, title, description, category, location, with_whom, emotions, photos)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['date'],
                sanitize($data['title']),
                sanitize($data['description']),
                $data['category'] ?? 'other',
                sanitize($data['location'] ?? ''),
                sanitize($data['with_whom'] ?? ''),
                $data['emotions'] ?? '',
                json_encode($data['photos'] ?? [])
            ]);

            $memoryId = $this->connection->lastInsertId();

            logActivity('Memory Saved', "ID: $memoryId, Title: {$data['title']}");

            return ['success' => true, 'id' => $memoryId, 'message' => SUCCESS_MESSAGES['memory_saved']];

        } catch (PDOException $e) {
            logActivity('Memory Save Error', $e->getMessage());
            return ['error' => 'Error al guardar el recuerdo'];
        }
    }

    public function getMemories($limit = 20) {
        try {
            $stmt = $this->connection->prepare("
                SELECT * FROM memories
                ORDER BY date DESC
                LIMIT ?
            ");

            $stmt->execute([$limit]);

            $memories = $stmt->fetchAll();

            // Decode JSON photos
            foreach ($memories as &$memory) {
                $memory['photos'] = json_decode($memory['photos'], true) ?? [];
            }

            return $memories;

        } catch (PDOException $e) {
            logActivity('Memories Fetch Error', $e->getMessage());
            return [];
        }
    }

    // Settings methods
    public function getSetting($key) {
        try {
            $stmt = $this->connection->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            $result = $stmt->fetch();

            return $result ? $result['setting_value'] : null;

        } catch (PDOException $e) {
            logActivity('Setting Fetch Error', $e->getMessage());
            return null;
        }
    }

    public function setSetting($key, $value) {
        try {
            $stmt = $this->connection->prepare("
                INSERT INTO settings (setting_key, setting_value)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP
            ");

            $stmt->execute([$key, $value]);

            logActivity('Setting Updated', "Key: $key, Value: $value");

            return ['success' => true, 'message' => SUCCESS_MESSAGES['settings_updated']];

        } catch (PDOException $e) {
            logActivity('Setting Update Error', $e->getMessage());
            return ['error' => 'Error al actualizar configuración'];
        }
    }

    // Statistics methods
    public function getStats() {
        try {
            $stats = [];

            // Count messages
            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM messages");
            $stats['messages'] = $stmt->fetch()['count'];

            // Count photos
            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM photos");
            $stats['photos'] = $stmt->fetch()['count'];

            // Count memories
            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM memories");
            $stats['memories'] = $stmt->fetch()['count'];

            // Get favorite counts
            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM messages WHERE is_favorite = 1");
            $stats['favorite_messages'] = $stmt->fetch()['count'];

            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM photos WHERE is_favorite = 1");
            $stats['favorite_photos'] = $stmt->fetch()['count'];

            $stmt = $this->connection->query("SELECT COUNT(*) as count FROM memories WHERE is_favorite = 1");
            $stats['favorite_memories'] = $stmt->fetch()['count'];

            return $stats;

        } catch (PDOException $e) {
            logActivity('Stats Fetch Error', $e->getMessage());
            return [];
        }
    }

    // Utility methods
    public function backupDatabase() {
        try {
            $tables = ['messages', 'photos', 'memories', 'settings', 'activity_log'];
            $backup = [];

            foreach ($tables as $table) {
                $stmt = $this->connection->query("SELECT * FROM $table");
                $backup[$table] = $stmt->fetchAll();
            }

            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.json';
            $filepath = __DIR__ . '/../backups/' . $filename;

            if (!is_dir(dirname($filepath))) {
                mkdir(dirname($filepath), 0755, true);
            }

            file_put_contents($filepath, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            logActivity('Database Backup', "File: $filename");

            return ['success' => true, 'file' => $filename, 'path' => $filepath];

        } catch (Exception $e) {
            logActivity('Backup Error', $e->getMessage());
            return ['error' => 'Error al crear respaldo'];
        }
    }
}
?>