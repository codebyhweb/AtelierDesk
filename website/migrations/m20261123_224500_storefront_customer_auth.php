<?php

use core\Application;

/**
 * Add customer authentication and credentials columns to customers table
 * Enables real storefront client auth, session persistence, saved measurements, and addresses.
 */
class m20261123_224500_storefront_customer_auth
{
    public function up()
    {
        $db = Application::$app->db;

        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM customers"), 'Field');

        if (!in_array('password_hash', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN password_hash VARCHAR(255) NULL AFTER email");
        }

        if (!in_array('auth_token', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN auth_token VARCHAR(120) NULL AFTER password_hash");
        }

        if (!in_array('city', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN city VARCHAR(100) NULL AFTER address");
        }

        if (!in_array('birthday', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN birthday VARCHAR(50) NULL AFTER preferred_colors");
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN IF EXISTS birthday");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN IF EXISTS city");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN IF EXISTS auth_token");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN IF EXISTS password_hash");
    }
}
