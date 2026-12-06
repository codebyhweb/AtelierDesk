<?php

use core\Application;

/**
 * Countries & states (seeded with Nigeria only for now) + a `state` column
 * on `studios` for the business-info (setup) form.
 */
class m20260813_000000_countries_states
{
    public function up()
    {
        $db = Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS countries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            code CHAR(2) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS states (
            id INT AUTO_INCREMENT PRIMARY KEY,
            country_id INT NOT NULL,
            name VARCHAR(120) NOT NULL,
            code VARCHAR(10) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_country (country_id)
        )");

        // Add a state column to studios (next to country).
        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM studios"), 'Field');
        if (!in_array('state', $cols, true)) {
            $db->pdo->exec("ALTER TABLE studios ADD COLUMN state VARCHAR(120) NULL AFTER country");
        }

        // Seed Nigeria (the only country for now).
        $db->table('countries')->insert(['name' => 'Nigeria', 'code' => 'NG']);
        $ngId = (int)$db->pdo->lastInsertId();

        $states = [
            'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno',
            'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'Gombe', 'Imo',
            'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos',
            'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers',
            'Sokoto', 'Taraba', 'Yobe', 'Zamfara', 'Federal Capital Territory',
        ];
        foreach ($states as $name) {
            $db->table('states')->insert([
                'country_id' => $ngId,
                'name' => $name,
                'code' => null,
            ]);
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS states");
        $db->pdo->exec("DROP TABLE IF EXISTS countries");
        $cols = array_column($db->fetchAll("SHOW COLUMNS FROM studios"), 'Field');
        if (in_array('state', $cols, true)) {
            $db->pdo->exec("ALTER TABLE studios DROP COLUMN state");
        }
    }
}
