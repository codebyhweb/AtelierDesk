<?php

use core\Application;

class m20260723_220000_plans_features_json
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Add is_admin to users
        $db->pdo->exec("ALTER TABLE users ADD COLUMN is_admin BOOLEAN DEFAULT FALSE");
        $db->pdo->exec("UPDATE users SET is_admin = 1 WHERE id = 1");

        // Add features_json to plans
        $db->pdo->exec("ALTER TABLE plans ADD COLUMN features_json TEXT NULL");

        // Seed default features_json for Free and Pro
        $freeJson = json_encode(['orders_limit' => 50, 'ai' => false, 'reports' => false]);
        $proJson = json_encode(['orders_limit' => 999999, 'ai' => true, 'reports' => true]);
        
        $db->pdo->exec("UPDATE plans SET features_json = '$freeJson' WHERE name = 'Free'");
        $db->pdo->exec("UPDATE plans SET features_json = '$proJson' WHERE name = 'Pro'");
    }

    public function down()
    {
        $db = Application::$app->db;
        // Fallback gracefully. SQLite does not support dropping columns easily.
        try {
            $db->pdo->exec("ALTER TABLE plans DROP COLUMN features_json");
            $db->pdo->exec("ALTER TABLE users DROP COLUMN is_admin");
        } catch (\Exception $e) { }
    }
}
