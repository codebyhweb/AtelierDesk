<?php

use core\Application;

class m20260723_150000_add_order_fields
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN order_number VARCHAR(50) UNIQUE");
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN garment_type VARCHAR(100)");
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN quantity INT DEFAULT 1");
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN priority VARCHAR(50) DEFAULT 'normal'");
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN assigned_staff VARCHAR(100)");
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN special_instructions TEXT");
    }

    public function down()
    {
        // SQLite doesn't support DROP COLUMN easily, so we usually just ignore it in down()
        // unless we recreate the table. Since this is an MVP, we will leave down() empty.
    }
}
