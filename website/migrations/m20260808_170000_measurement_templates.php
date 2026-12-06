<?php

use core\Application;

class m20260808_170000_measurement_templates
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS measurement_templates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            name VARCHAR(50) NOT NULL,
            key_name VARCHAR(50) NOT NULL UNIQUE,
            fields JSON NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $templates = [
            ['male', 'Male', ['Neck', 'Chest', 'Shoulder', 'Sleeve', 'Armhole', 'Waist', 'Hip', 'Thigh', 'Knee', 'Ankle', 'Trouser Length']],
            ['female', 'Female', ['Neck', 'Bust', 'Chest', 'Shoulder', 'Sleeve', 'Armhole', 'Waist', 'Hip', 'Thigh', 'Knee', 'Ankle', 'Dress Length', 'Skirt Length']],
            ['child', 'Child', ['Neck', 'Chest', 'Shoulder', 'Sleeve', 'Armhole', 'Waist', 'Hip', 'Dress Length', 'Skirt Length']],
            ['custom', 'Custom', ['Neck', 'Chest', 'Bust', 'Waist', 'Hip', 'Shoulder', 'Sleeve', 'Armhole', 'Trouser Length', 'Thigh', 'Knee', 'Ankle', 'Dress Length', 'Skirt Length']],
        ];

        foreach ($templates as $t) {
            $data = random_bytes(16);
            $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
            $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
            $uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));

            $db->table('measurement_templates')->insert([
                'uuid' => $uuid,
                'name' => $t[1],
                'key_name' => $t[0],
                'fields' => json_encode($t[2]),
            ]);
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE measurement_templates");
    }
}
