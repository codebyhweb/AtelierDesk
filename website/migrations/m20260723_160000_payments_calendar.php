<?php

use core\Application;

class m20260723_160000_payments_calendar
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Add discount to orders
        $db->pdo->exec("ALTER TABLE orders ADD COLUMN discount DECIMAL(10,2) DEFAULT 0.00 AFTER total_amount");

        // Add reference and notes to payments
        $db->pdo->exec("ALTER TABLE payments ADD COLUMN reference_number VARCHAR(100) NULL AFTER payment_method");
        $db->pdo->exec("ALTER TABLE payments ADD COLUMN notes TEXT NULL AFTER reference_number");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE payments DROP COLUMN notes");
        $db->pdo->exec("ALTER TABLE payments DROP COLUMN reference_number");
        $db->pdo->exec("ALTER TABLE orders DROP COLUMN discount");
    }
}
