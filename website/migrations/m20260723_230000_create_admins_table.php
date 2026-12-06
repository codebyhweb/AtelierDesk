<?php

use core\Application;

class m20260723_230000_create_admins_table
{
    public function up()
    {
        $db = Application::$app->db;
        
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $db->pdo->exec("INSERT INTO admins (username, password) VALUES ('superadmin', '$password')");

        try {
            $db->pdo->exec("ALTER TABLE users DROP COLUMN is_admin");
        } catch (\Exception $e) {}
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE admins");
    }
}
