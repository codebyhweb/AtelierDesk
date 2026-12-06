<?php

use core\Application;

/**
 * Migration for AtelierDesk Storefront Feature
 * Creates tables for store settings, categories, products, orders, and order items.
 */
class m20261123_180000_storefront
{
    public function up()
    {
        $db = Application::$app->db;

        // 1. Store Settings (per studio)
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS store_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INT NOT NULL UNIQUE,
            store_name VARCHAR(150) NOT NULL,
            slug VARCHAR(100) NOT NULL UNIQUE,
            headline VARCHAR(255) NULL,
            bio TEXT NULL,
            template VARCHAR(50) DEFAULT 'luxury_atelier',
            primary_color VARCHAR(20) DEFAULT '#0E7A66',
            accent_color VARCHAR(20) DEFAULT '#C0714A',
            banner_url VARCHAR(500) NULL,
            logo_url VARCHAR(500) NULL,
            announcement_bar VARCHAR(255) NULL,
            contact_email VARCHAR(150) NULL,
            contact_phone VARCHAR(50) NULL,
            whatsapp_number VARCHAR(50) NULL,
            instagram_handle VARCHAR(100) NULL,
            address TEXT NULL,
            currency VARCHAR(10) DEFAULT 'NGN',
            payment_methods TEXT NULL,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 2. Store Categories
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS store_categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            description TEXT NULL,
            sort_order INT DEFAULT 0,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_studio_categories (studio_id, slug),
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 3. Store Products
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS store_products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INT NOT NULL,
            category_id INT NULL,
            name VARCHAR(200) NOT NULL,
            slug VARCHAR(200) NOT NULL,
            description TEXT NULL,
            price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            compare_at_price DECIMAL(12,2) NULL,
            is_bespoke TINYINT(1) DEFAULT 0,
            type VARCHAR(50) DEFAULT 'ready_to_wear',
            images TEXT NULL,
            sizes TEXT NULL,
            colors TEXT NULL,
            fabrics TEXT NULL,
            stock_quantity INT DEFAULT -1,
            is_featured TINYINT(1) DEFAULT 0,
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_studio_prod_slug (studio_id, slug),
            INDEX idx_studio_prod_status (studio_id, status),
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES store_categories(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 4. Store Orders
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS store_orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INT NOT NULL,
            order_number VARCHAR(50) NOT NULL,
            customer_name VARCHAR(150) NOT NULL,
            customer_email VARCHAR(150) NOT NULL,
            customer_phone VARCHAR(50) NOT NULL,
            shipping_address TEXT NOT NULL,
            city VARCHAR(100) NULL,
            state VARCHAR(100) NULL,
            country VARCHAR(100) DEFAULT 'Nigeria',
            notes TEXT NULL,
            custom_measurements TEXT NULL,
            subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            shipping_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            total_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            payment_method VARCHAR(50) NOT NULL DEFAULT 'bank_transfer',
            payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
            paystack_reference VARCHAR(150) NULL,
            order_status VARCHAR(30) NOT NULL DEFAULT 'pending',
            synced_order_id INT NULL,
            synced_customer_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_studio_orders (studio_id, created_at),
            FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 5. Store Order Items
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS store_order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NULL,
            product_name VARCHAR(255) NOT NULL,
            price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            quantity INT NOT NULL DEFAULT 1,
            selected_size VARCHAR(50) NULL,
            selected_color VARCHAR(50) NULL,
            image_url VARCHAR(500) NULL,
            total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES store_orders(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES store_products(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS store_order_items");
        $db->pdo->exec("DROP TABLE IF EXISTS store_orders");
        $db->pdo->exec("DROP TABLE IF EXISTS store_products");
        $db->pdo->exec("DROP TABLE IF EXISTS store_categories");
        $db->pdo->exec("DROP TABLE IF EXISTS store_settings");
    }
}
