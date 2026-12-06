<?php

use core\Application;

/**
 * Push-notification devices + notification metadata.
 * `push_tokens` stores Expo push tokens per studio/user.
 * Adds a `data` column to notifications for entity links + dedupe keys.
 */
class m20260813_020000_push_notifications
{
    public function up()
    {
        $db = Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS push_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            user_id INTEGER NULL,
            token VARCHAR(255) NOT NULL UNIQUE,
            platform VARCHAR(20) DEFAULT 'unknown',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM notifications"), 'Field');
        if (!in_array('data', $cols, true)) {
            $db->pdo->exec("ALTER TABLE notifications ADD COLUMN data TEXT NULL");
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS push_tokens");

        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM notifications"), 'Field');
        if (in_array('data', $cols, true)) {
            $db->pdo->exec("ALTER TABLE notifications DROP COLUMN data");
        }
    }
}
