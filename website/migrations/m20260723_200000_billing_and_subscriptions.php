<?php

use core\Application;

class m20260723_200000_billing_and_subscriptions
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Subscriptions Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            studio_id INTEGER NOT NULL,
            plan_name VARCHAR(100) NOT NULL DEFAULT 'Free',
            status VARCHAR(50) NOT NULL DEFAULT 'active',
            start_date DATE NOT NULL,
            end_date DATE NULL,
            auto_renew BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        // Invoices Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS invoices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'pending', -- pending, paid, failed
            due_date DATE NOT NULL,
            paid_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");

        // Billing Details
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS billing_details (
            id INT AUTO_INCREMENT PRIMARY KEY,
            studio_id INTEGER NOT NULL UNIQUE,
            address TEXT NULL,
            tax_id VARCHAR(100) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE billing_details");
        $db->pdo->exec("DROP TABLE invoices");
        $db->pdo->exec("DROP TABLE subscriptions");
    }
}
