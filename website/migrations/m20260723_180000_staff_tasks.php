<?php

use core\Application;

class m20260723_180000_staff_tasks
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Alter Users table for Staff roles
        $db->pdo->exec("ALTER TABLE users ADD COLUMN studio_id INT NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'owner'");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN permissions TEXT NULL"); // JSON array

        // Tasks Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            order_id INTEGER NULL,
            title VARCHAR(255) NOT NULL,
            assigned_to INTEGER NOT NULL,
            deadline DATE NULL,
            status VARCHAR(50) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE,
            FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE tasks");
        $db->pdo->exec("ALTER TABLE users DROP COLUMN permissions");
        $db->pdo->exec("ALTER TABLE users DROP COLUMN role");
        $db->pdo->exec("ALTER TABLE users DROP COLUMN studio_id");
    }
}
