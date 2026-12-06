<?php

use core\Application;

class m20260723_240088_update_admins_to_email
{
    public function up()
    {
        $db = Application::$app->db;
        $driver = $db->pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        $pk = ($driver === 'sqlite') ? "INTEGER PRIMARY KEY AUTOINCREMENT" : "INT AUTO_INCREMENT PRIMARY KEY";
        
        $db->pdo->exec("DROP TABLE IF EXISTS admins");
        
        $db->pdo->exec("CREATE TABLE admins (
            id $pk,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $password = password_hash('123456789', PASSWORD_DEFAULT);
        $db->pdo->exec("INSERT INTO admins (email, password) VALUES ('atelierdesk@hwebtechnologies.com', '$password')");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS admins");
    }
}
