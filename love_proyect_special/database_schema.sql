-- Amor Eterno - Database Schema
-- Complete database structure for the romantic web application
-- Run this script to set up the database manually

-- Create database (run this separately if needed)
-- CREATE DATABASE IF NOT EXISTS amor_eterno CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE amor_eterno;

-- Messages table
-- Stores love messages with different types and moods
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('love', 'gratitude', 'promise', 'dream') DEFAULT 'love',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_favorite BOOLEAN DEFAULT FALSE,
    mood VARCHAR(50) DEFAULT 'happy',
    INDEX idx_type (type),
    INDEX idx_created_at (created_at),
    INDEX idx_favorite (is_favorite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Photos table
-- Stores uploaded photos with metadata
CREATE TABLE IF NOT EXISTS photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_favorite BOOLEAN DEFAULT FALSE,
    INDEX idx_category (category),
    INDEX idx_created_at (created_at),
    INDEX idx_favorite (is_favorite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Memories table
-- Stores special memories with detailed information
CREATE TABLE IF NOT EXISTS memories (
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
    is_favorite BOOLEAN DEFAULT FALSE,
    INDEX idx_date (date),
    INDEX idx_category (category),
    INDEX idx_created_at (created_at),
    INDEX idx_favorite (is_favorite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings table
-- Application configuration and user preferences
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity log table
-- Logs all application activities for security and debugging
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_action (action),
    INDEX idx_created_at (created_at),
    INDEX idx_ip_address (ip_address)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('app_name', 'Amor Eterno'),
('app_version', '1.0.0'),
('theme_color', '#ff1493'),
('background_music', 'true'),
('animations_enabled', 'true'),
('auto_save', 'true'),
('language', 'es'),
('timezone', 'America/Lima'),
('max_file_size', '10485760'), -- 10MB
('allowed_extensions', '["jpg","jpeg","png","gif","webp"]'),
('items_per_page', '20'),
('enable_logging', 'true'),
('maintenance_mode', 'false')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert sample data for demonstration
-- Sample messages
INSERT INTO messages (title, content, type, mood) VALUES
('Mi Amor Eterno', 'Cada día que pasa me enamoro más de ti. Eres mi razón de ser, mi luz en la oscuridad, mi amor eterno.', 'love', 'happy'),
('Gracias por Existir', 'Gracias por ser quien eres, por iluminar mi vida con tu sonrisa, por amarme como lo haces.', 'gratitude', 'grateful'),
('Promesa Eterna', 'Te prometo estar siempre a tu lado, amarte incondicionalmente, ser tu compañero fiel en esta aventura llamada vida.', 'promise', 'loving'),
('Nuestros Sueños', 'Sueño con un futuro juntos, con momentos felices, con una vida llena de amor y felicidad a tu lado.', 'dream', 'dreamy');

-- Sample memories
INSERT INTO memories (date, title, description, category, location, with_whom, emotions) VALUES
(DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY), 'Nuestro Primer Encuentro', 'El día que te conocí cambió mi vida para siempre. Fue mágico, especial, inolvidable.', 'romantic', 'Centro de la ciudad', 'Solo nosotros dos', 'Felicidad, emoción, amor a primera vista'),
(DATE_SUB(CURRENT_DATE, INTERVAL 15 DAY), 'Viaje a la Playa', 'Un fin de semana perfecto en la playa, caminando de la mano, viendo el atardecer juntos.', 'vacation', 'Playa hermosa', 'Los dos enamorados', 'Paz, romance, felicidad absoluta'),
(DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY), 'Cena Especial', 'Una cena romántica con velas, música suave y conversación hasta el amanecer.', 'romantic', 'Restaurante favorito', 'Solo nosotros dos', 'Romance, intimidad, conexión profunda');

-- Create indexes for better performance
CREATE INDEX idx_messages_type_created ON messages (type, created_at);
CREATE INDEX idx_messages_favorite_created ON messages (is_favorite, created_at);
CREATE INDEX idx_photos_category_created ON photos (category, created_at);
CREATE INDEX idx_memories_date_category ON memories (date, category);
CREATE INDEX idx_activity_log_action_created ON activity_log (action, created_at);

-- Create a view for statistics
CREATE OR REPLACE VIEW app_statistics AS
SELECT
    (SELECT COUNT(*) FROM messages) as total_messages,
    (SELECT COUNT(*) FROM messages WHERE is_favorite = 1) as favorite_messages,
    (SELECT COUNT(*) FROM photos) as total_photos,
    (SELECT COUNT(*) FROM photos WHERE is_favorite = 1) as favorite_photos,
    (SELECT COUNT(*) FROM memories) as total_memories,
    (SELECT COUNT(*) FROM memories WHERE is_favorite = 1) as favorite_memories,
    (SELECT COUNT(*) FROM activity_log) as total_activities,
    (SELECT MAX(created_at) FROM messages) as last_message_date,
    (SELECT MAX(created_at) FROM photos) as last_photo_date,
    (SELECT MAX(created_at) FROM memories) as last_memory_date;

-- Create a stored procedure for cleaning old logs (optional)
DELIMITER //
CREATE PROCEDURE clean_old_logs(IN days_old INT)
BEGIN
    DELETE FROM activity_log
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_old DAY);
END //
DELIMITER ;

-- Create a trigger to log message activities
DELIMITER //
CREATE TRIGGER log_message_insert
AFTER INSERT ON messages
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, details, ip_address)
    VALUES ('message_created', CONCAT('Message ID: ', NEW.id, ', Type: ', NEW.type), 'system');
END //
DELIMITER ;

-- Create a trigger to log photo activities
DELIMITER //
CREATE TRIGGER log_photo_insert
AFTER INSERT ON photos
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, details, ip_address)
    VALUES ('photo_uploaded', CONCAT('Photo ID: ', NEW.id, ', Filename: ', NEW.filename), 'system');
END //
DELIMITER ;

-- Create a trigger to log memory activities
DELIMITER //
CREATE TRIGGER log_memory_insert
AFTER INSERT ON memories
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, details, ip_address)
    VALUES ('memory_created', CONCAT('Memory ID: ', NEW.id, ', Title: ', NEW.title), 'system');
END //
DELIMITER ;

-- Grant permissions (adjust username as needed)
-- GRANT ALL PRIVILEGES ON amor_eterno.* TO 'app_user'@'localhost' IDENTIFIED BY 'secure_password';
-- FLUSH PRIVILEGES;