<?php

use core\Application;

class m20260808_120000_add_api_tokens
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN api_token VARCHAR(255) NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN api_token_expires_at DATETIME NULL");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE users DROP COLUMN api_token");
        $db->pdo->exec("ALTER TABLE users DROP COLUMN api_token_expires_at");
    }
}
