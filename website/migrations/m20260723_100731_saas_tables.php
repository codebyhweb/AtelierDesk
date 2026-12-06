<?php

use core\Application;

class m20260723_100731_saas_tables
{
    public function up()
    {
        $db = Application::$app->db;
        // Studios
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS studios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            user_id INTEGER NOT NULL,
            name VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Customers
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS customers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            measurements TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Orders
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            customer_id INTEGER NOT NULL,
            description TEXT,
            total_amount DECIMAL(10, 2) DEFAULT 0.00,
            amount_paid DECIMAL(10, 2) DEFAULT 0.00,
            status VARCHAR(50) DEFAULT 'pending',
            due_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Payments
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            order_id INTEGER NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            payment_method VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE payments");
        $db->pdo->exec("DROP TABLE orders");
        $db->pdo->exec("DROP TABLE customers");
        $db->pdo->exec("DROP TABLE studios");
    }
}
