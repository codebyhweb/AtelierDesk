<?php

use core\Application;

class m20260723_270000_ensure_uuids
{
    public function up()
    {
        $db = Application::$app->db;

        $tables = [
            'support_tickets', 'announcements', 'login_history', 'activity_logs',
            'admins', 'plans', 'subscriptions', 'invoices', 'billing_details',
            'expenses', 'order_messages', 'tasks', 'notifications', 'inventory',
            'order_logs', 'order_files', 'customer_measurements', 'email_logs',
            'studios', 'customers', 'orders', 'payments', 'users'
        ];

        foreach ($tables as $table) {
            try {
                $db->pdo->exec("ALTER TABLE {$table} ADD COLUMN uuid VARCHAR(36)");
                
                // If it succeeds, let's populate existing rows with a UUID
                $rows = $db->pdo->query("SELECT id FROM {$table} WHERE uuid IS NULL")->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $uuid = $this->generateUuid();
                    $db->pdo->exec("UPDATE {$table} SET uuid = '{$uuid}' WHERE id = {$row['id']}");
                }
            } catch (\Exception $e) {
                // Column likely already exists
                // Just populate any missing ones
                try {
                    $rows = $db->pdo->query("SELECT id FROM {$table} WHERE uuid IS NULL")->fetchAll(\PDO::FETCH_ASSOC);
                    foreach ($rows as $row) {
                        $uuid = $this->generateUuid();
                        $db->pdo->exec("UPDATE {$table} SET uuid = '{$uuid}' WHERE id = {$row['id']}");
                    }
                } catch (\Exception $e2) {}
            }
        }
    }

    private function generateUuid()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function down()
    {
        // Down not necessary
    }
}
