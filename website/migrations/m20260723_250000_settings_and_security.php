<?php

use core\Application;

class m20260723_250000_settings_and_security
{
    public function up()
    {
        $db = Application::$app->db;

        // Login History
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS login_history (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INTEGER NOT NULL,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            status VARCHAR(50) DEFAULT 'success',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");

        // Activity Logs
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            studio_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            action VARCHAR(100) NOT NULL,
            description TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");

        // Add Security Columns to users
        try { $db->pdo->exec("ALTER TABLE users ADD COLUMN two_factor_secret VARCHAR(255) NULL"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE users ADD COLUMN two_factor_enabled TINYINT DEFAULT 0"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE users ADD COLUMN email_verified_at TIMESTAMP NULL"); } catch (\Exception $e) {}

        // Add Notification Prefs to studios
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN notification_prefs TEXT NULL"); } catch (\Exception $e) {}
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE activity_logs");
        $db->pdo->exec("DROP TABLE login_history");
    }
}
