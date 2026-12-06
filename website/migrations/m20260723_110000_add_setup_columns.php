<?php

use core\Application;

class m20260723_110000_add_setup_columns
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Add phone to users
        try {
            $db->pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(50)");
        } catch (\Exception $e) {}

        // Add setup columns to studios
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN logo_path VARCHAR(255)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN phone VARCHAR(50)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN whatsapp VARCHAR(50)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN email VARCHAR(255)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN address TEXT"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN country VARCHAR(100)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN currency VARCHAR(10)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN timezone VARCHAR(100)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN business_type TEXT"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN measurement_system VARCHAR(20)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN working_days VARCHAR(100)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN default_delivery_period VARCHAR(50)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN working_hours VARCHAR(100)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN reminder_schedule VARCHAR(100)"); } catch (\Exception $e) {}
        try { $db->pdo->exec("ALTER TABLE studios ADD COLUMN setup_completed TINYINT DEFAULT 0"); } catch (\Exception $e) {}
    }

    public function down()
    {
        // SQLite doesn't easily support dropping columns without recreating the table.
    }
}
