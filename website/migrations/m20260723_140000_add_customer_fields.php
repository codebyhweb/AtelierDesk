<?php

use core\Application;

class m20260723_140000_add_customer_fields
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN email VARCHAR(255) NULL");
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN address TEXT NULL");
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN notes TEXT NULL");
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN preferred_style VARCHAR(255) NULL");
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN preferred_colors VARCHAR(255) NULL");
        $db->pdo->exec("ALTER TABLE customers ADD COLUMN is_archived TINYINT(1) DEFAULT 0");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN is_archived");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN preferred_colors");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN preferred_style");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN notes");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN address");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN email");
    }
}
