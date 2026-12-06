<?php

use core\Application;

class m20260808_130000_add_verify_token
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN verify_token VARCHAR(64) NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN verify_token_expires_at DATETIME NULL");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE users DROP COLUMN verify_token");
        $db->pdo->exec("ALTER TABLE users DROP COLUMN verify_token_expires_at");
    }
}
