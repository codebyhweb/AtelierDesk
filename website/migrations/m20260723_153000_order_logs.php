<?php

use core\Application;

class m20260723_153000_order_logs
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS order_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            type VARCHAR(50) NOT NULL DEFAULT 'note',
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )");
        
        // Let's also update existing status values that aren't matching the new lifecycle
        $db->pdo->exec("UPDATE orders SET status = 'draft' WHERE status = 'pending'");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE order_logs");
    }
}
