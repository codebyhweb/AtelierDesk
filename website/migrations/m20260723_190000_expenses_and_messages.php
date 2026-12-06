<?php

use core\Application;

class m20260723_190000_expenses_and_messages
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Expenses Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS expenses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            category VARCHAR(100) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            description TEXT,
            expense_date DATE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        // Order Messages (Customer Chat)
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS order_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            order_id INTEGER NOT NULL,
            sender_type VARCHAR(20) NOT NULL DEFAULT 'customer', -- 'customer' or 'studio'
            message TEXT NOT NULL,
            is_read BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE order_messages");
        $db->pdo->exec("DROP TABLE expenses");
    }
}
