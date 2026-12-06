<?php

use core\Application;

class m20260723_210000_create_plans_table
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Plans Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS plans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            features TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Insert default plans
        $db->pdo->exec("INSERT INTO plans (name, price, features) VALUES ('Free', 0.00, 'Basic CRM, Up to 50 Orders')");
        $db->pdo->exec("INSERT INTO plans (name, price, features) VALUES ('Pro', 15000.00, 'Unlimited Orders, AI Assistant, Advanced Reports')");

        // Alter subscriptions table to use plan_id instead of plan_name
        $db->pdo->exec("ALTER TABLE subscriptions ADD COLUMN plan_id INTEGER NULL AFTER studio_id");
        $db->pdo->exec("UPDATE subscriptions SET plan_id = (SELECT id FROM plans WHERE name = subscriptions.plan_name) WHERE plan_name IS NOT NULL");
        // For sqlite/mysql cross compatibility we might just leave plan_name or drop it. We'll drop it later or keep it as legacy. Let's drop it if it's MySQL.
        try {
            $db->pdo->exec("ALTER TABLE subscriptions DROP COLUMN plan_name");
            $db->pdo->exec("ALTER TABLE subscriptions ADD FOREIGN KEY (plan_id) REFERENCES plans(id)");
        } catch (\Exception $e) {
            // In SQLite, DROP COLUMN might not be supported depending on version, so we fail silently.
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE plans");
        // We won't try to revert the ALTER TABLE for simplicity in this mockup.
    }
}
