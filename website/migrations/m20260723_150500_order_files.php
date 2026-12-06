<?php

use core\Application;

class m20260723_150500_order_files
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS order_files (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            order_id INT NOT NULL,
            file_type VARCHAR(50),
            file_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE order_files");
    }
}
