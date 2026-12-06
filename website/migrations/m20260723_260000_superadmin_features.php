<?php

use core\Application;

class m20260723_260000_superadmin_features
{
    public function up()
    {
        $db = Application::$app->db;

        // Support Tickets
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS support_tickets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            studio_id INTEGER NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            status VARCHAR(50) DEFAULT 'open', -- open, closed
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        // Announcements
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS announcements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            status VARCHAR(50) DEFAULT 'active', -- active, inactive
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Studio Status
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN status VARCHAR(50) DEFAULT 'active'"); } catch (\Exception $e) {}
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE announcements");
        $db->pdo->exec("DROP TABLE support_tickets");
    }
}
