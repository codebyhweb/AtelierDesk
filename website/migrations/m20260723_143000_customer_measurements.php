<?php

use core\Application;

class m20260723_143000_customer_measurements
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS customer_measurements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            customer_id INT NOT NULL,
            profile_name VARCHAR(255) NOT NULL,
            template VARCHAR(50) NOT NULL,
            measurements_data JSON,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE customer_measurements");
    }
}
