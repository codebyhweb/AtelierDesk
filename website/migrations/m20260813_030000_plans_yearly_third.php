<?php

use core\Application;

/**
 * Yearly pricing on plans + a third (Business) plan + subscription cycle.
 * Adds plans.price_yearly, subscriptions.billing_cycle/billing_amount.
 */
class m20260813_030000_plans_yearly_third
{
    public function up()
    {
        $db = Application::$app->db;

        $planCols = array_column($db->fetchAll("SHOW COLUMNS FROM plans"), 'Field');
        if (!in_array('price_yearly', $planCols, true)) {
            $db->pdo->exec("ALTER TABLE plans ADD COLUMN price_yearly DECIMAL(10,2) DEFAULT 0.00");
        }

        $subCols = array_column($db->fetchAll("SHOW COLUMNS FROM subscriptions"), 'Field');
        if (!in_array('billing_cycle', $subCols, true)) {
            $db->pdo->exec("ALTER TABLE subscriptions ADD COLUMN billing_cycle VARCHAR(10) DEFAULT 'monthly'");
        }
        if (!in_array('billing_amount', $subCols, true)) {
            $db->pdo->exec("ALTER TABLE subscriptions ADD COLUMN billing_amount DECIMAL(10,2) DEFAULT 0.00");
        }

        // Yearly pricing for the seeded plans.
        $db->pdo->exec("UPDATE plans SET price_yearly = 0.00 WHERE name = 'Free'");
        $db->pdo->exec("UPDATE plans SET price_yearly = 150000.00 WHERE name = 'Pro' AND (price_yearly IS NULL OR price_yearly = 0)");

        // Third plan: Business (₦30,000/mo or ₦300,000/yr).
        $existing = $db->table('plans')->where('name', 'Business')->first();
        if (!$existing) {
            $db->table('plans')->insert([
                'name' => 'Business',
                'price' => 30000.00,
                'price_yearly' => 300000.00,
                'features' => 'Unlimited Orders, AI Assistant, Advanced Reports, Priority Support, Multiple Staff',
            ]);
            $bizId = (int)$db->pdo->lastInsertId();
            $db->pdo->exec(
                "UPDATE plans SET features_json = " . $db->pdo->quote(json_encode([
                    'orders_limit' => 999999,
                    'ai' => true,
                    'reports' => true,
                    'staff' => true,
                ])) . " WHERE id = {$bizId}"
            );
        }
    }

    public function down()
    {
        // Best-effort: leave columns/rows for an MVP.
    }
}
