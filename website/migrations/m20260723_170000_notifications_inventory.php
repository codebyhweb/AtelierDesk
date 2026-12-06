<?php

use core\Application;

class m20260723_170000_notifications_inventory
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Notifications Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            type VARCHAR(50) DEFAULT 'system',
            is_read BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        // Inventory Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS inventory (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            category VARCHAR(50) NOT NULL,
            name VARCHAR(255) NOT NULL,
            quantity DECIMAL(10,2) DEFAULT 0.00,
            unit VARCHAR(50) NOT NULL,
            supplier VARCHAR(255) NULL,
            purchase_price DECIMAL(10,2) DEFAULT 0.00,
            selling_price DECIMAL(10,2) DEFAULT 0.00,
            minimum_stock DECIMAL(10,2) DEFAULT 0.00,
            expiry_date DATE NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE inventory");
        $db->pdo->exec("DROP TABLE notifications");
    }
}
