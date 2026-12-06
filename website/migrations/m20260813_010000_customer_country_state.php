<?php

use core\Application;

/**
 * Country & state on customers (shared lookup with the studios setup).
 */
class m20260813_010000_customer_country_state
{
    public function up()
    {
        $db = Application::$app->db;
        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM customers"), 'Field');
        if (!in_array('country', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN country VARCHAR(120) NULL");
        }
        if (!in_array('state', $cols, true)) {
            $db->pdo->exec("ALTER TABLE customers ADD COLUMN state VARCHAR(120) NULL");
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN state");
        $db->pdo->exec("ALTER TABLE customers DROP COLUMN country");
    }
}
