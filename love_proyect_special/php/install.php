<?php
// Amor Eterno - Installation Script
// Sets up the application database and initial configuration

session_start();
require_once 'config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = sanitize($_POST['db_host'] ?? 'localhost');
    $dbName = sanitize($_POST['db_name'] ?? 'amor_eterno');
    $dbUser = sanitize($_POST['db_user'] ?? '');
    $dbPass = $_POST['db_pass'] ?? '';
    $adminEmail = sanitize($_POST['admin_email'] ?? '');

    // Validate input
    if (empty($dbUser) || empty($dbName)) {
        $error = 'Por favor complete todos los campos requeridos.';
    } elseif (!validateEmail($adminEmail)) {
        $error = 'Por favor ingrese un email válido.';
    } else {
        try {
            // Test database connection
            $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            // Create database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // Select the database
            $pdo->exec("USE `$dbName`");

            // Create tables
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                // Settings table
                "CREATE TABLE IF NOT EXISTS settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    setting_key VARCHAR(100) UNIQUE NOT NULL,
                    setting_value TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                // Activity log table
                "CREATE TABLE IF NOT EXISTS activity_log (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    action VARCHAR(100) NOT NULL,
                    details TEXT,
                    ip_address VARCHAR(45),
                    user_agent TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            ];

            foreach ($tables as $table) {
                $pdo->exec($table);
            }

            // Insert default settings
            $defaultSettings = [
                ['app_name', APP_NAME],
                ['app_version', APP_VERSION],
                ['theme_color', '#ff1493'],
                ['background_music', 'true'],
                ['animations_enabled', 'true'],
                ['auto_save', 'true'],
                ['language', 'es'],
                ['timezone', 'America/Lima'],
                ['admin_email', $adminEmail],
                ['installed_at', date('Y-m-d H:i:s')]
            ];

            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");

            foreach ($defaultSettings as $setting) {
                $stmt->execute($setting);
            }

            // Insert sample data
            insertSampleData($pdo);

            // Create config file
            $configContent = "<?php\n";
            $configContent .= "// Amor Eterno - Database Configuration\n";
            $configContent .= "// Generated by installation script on " . date('Y-m-d H:i:s') . "\n\n";
            $configContent .= "define('DB_HOST', '$dbHost');\n";
            $configContent .= "define('DB_NAME', '$dbName');\n";
            $configContent .= "define('DB_USER', '$dbUser');\n";
            $configContent .= "define('DB_PASS', '$dbPass');\n";
            $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
            $configContent .= "// Installation completed\n";
            $configContent .= "define('INSTALLED', true);\n";
            $configContent .= "define('INSTALL_DATE', '" . date('Y-m-d H:i:s') . "');\n";

            $configFile = __DIR__ . '/db_config.php';
            file_put_contents($configFile, $configContent);

            // Create uploads directory
            $uploadDir = __DIR__ . '/../uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Create backups directory
            $backupDir = __DIR__ . '/../backups';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $message = '¡Instalación completada exitosamente! La aplicación está lista para usar.';

            logActivity('Installation Completed', "Database: $dbName, Admin Email: $adminEmail");

        } catch (PDOException $e) {
            $error = 'Error de conexión a la base de datos: ' . $e->getMessage();
            logActivity('Installation Error', $e->getMessage());
        }
    }
}

function insertSampleData($pdo) {
    // Sample messages
    $sampleMessages = [
        [
            'title' => 'Mi Amor Eterno',
            'content' => 'Cada día que pasa me enamoro más de ti. Eres mi razón de ser, mi luz en la oscuridad, mi amor eterno.',
            'type' => 'love',
            'mood' => 'happy'
        ],
        [
            'title' => 'Gracias por Existir',
            'content' => 'Gracias por ser quien eres, por iluminar mi vida con tu sonrisa, por amarme como lo haces.',
            'type' => 'gratitude',
            'mood' => 'grateful'
        ],
        [
            'title' => 'Promesa Eterna',
            'content' => 'Te prometo estar siempre a tu lado, amarte incondicionalmente, ser tu compañero fiel en esta aventura llamada vida.',
            'type' => 'promise',
            'mood' => 'loving'
        ],
        [
            'title' => 'Nuestros Sueños',
            'content' => 'Sueño con un futuro juntos, con momentos felices, con una vida llena de amor y felicidad a tu lado.',
            'type' => 'dream',
            'mood' => 'dreamy'
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO messages (title, content, type, mood) VALUES (?, ?, ?, ?)");
    foreach ($sampleMessages as $message) {
        $stmt->execute([$message['title'], $message['content'], $message['type'], $message['mood']]);
    }

    // Sample memories
    $sampleMemories = [
        [
            'date' => date('Y-m-d', strtotime('-30 days')),
            'title' => 'Nuestro Primer Encuentro',
            'description' => 'El día que te conocí cambió mi vida para siempre. Fue mágico, especial, inolvidable.',
            'category' => 'romantic',
            'location' => 'Centro de la ciudad',
            'with_whom' => 'Solo nosotros dos',
            'emotions' => 'Felicidad, emoción, amor a primera vista'
        ],
        [
            'date' => date('Y-m-d', strtotime('-15 days')),
            'title' => 'Viaje a la Playa',
            'description' => 'Un fin de semana perfecto en la playa, caminando de la mano, viendo el atardecer juntos.',
            'category' => 'vacation',
            'location' => 'Playa hermosa',
            'with_whom' => 'Los dos enamorados',
            'emotions' => 'Paz, romance, felicidad absoluta'
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO memories (date, title, description, category, location, with_whom, emotions) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($sampleMemories as $memory) {
        $stmt->execute([
            $memory['date'],
            $memory['title'],
            $memory['description'],
            $memory['category'],
            $memory['location'],
            $memory['with_whom'],
            $memory['emotions']
        ]);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Amor Eterno</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .install-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }

        .install-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .install-header h1 {
            color: #ff1493;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .install-header p {
            color: #666;
            font-size: 1.1em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ff1493;
        }

        .btn-install {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ff1493 0%, #ff69b4 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-install:hover {
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .requirements {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .requirements h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .requirements ul {
            list-style: none;
            padding: 0;
        }

        .requirements li {
            padding: 5px 0;
            color: #666;
        }

        .requirements li:before {
            content: "✓";
            color: #28a745;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1>💝 Amor Eterno</h1>
            <p>Instalación de la aplicación</p>
        </div>

        <div class="requirements">
            <h3>Requisitos del sistema</h3>
            <ul>
                <li>PHP 7.4 o superior</li>
                <li>MySQL 5.7 o superior</li>
                <li>Extensiones PHP: PDO, PDO_MySQL, GD</li>
                <li>Permisos de escritura en el directorio</li>
            </ul>
        </div>

        <?php if ($message): ?>
            <div class="message success">
                <?php echo $message; ?>
                <br><br>
                <a href="../index.html" style="color: #155724; text-decoration: underline;">Ir a la aplicación</a>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!$message): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="db_host">Servidor de Base de Datos</label>
                    <input type="text" id="db_host" name="db_host" value="localhost" required>
                </div>

                <div class="form-group">
                    <label for="db_name">Nombre de la Base de Datos</label>
                    <input type="text" id="db_name" name="db_name" value="amor_eterno" required>
                </div>

                <div class="form-group">
                    <label for="db_user">Usuario de Base de Datos</label>
                    <input type="text" id="db_user" name="db_user" required>
                </div>

                <div class="form-group">
                    <label for="db_pass">Contraseña de Base de Datos</label>
                    <input type="password" id="db_pass" name="db_pass">
                </div>

                <div class="form-group">
                    <label for="admin_email">Email del Administrador</label>
                    <input type="email" id="admin_email" name="admin_email" required>
                </div>

                <button type="submit" class="btn-install">
                    Instalar Amor Eterno 💖
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>