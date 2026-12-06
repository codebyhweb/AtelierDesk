<?php

use core\Application;

/**
 * Drop the now-unused `users.studio_id` column.
 *
 * The studio link is the `studios.user_id` owner column (used by both the
 * web app and the mobile API). Staff links previously stored on
 * `users.studio_id` are moved into a dedicated `staff` junction table so
 * the staff feature keeps working.
 */
class m20260808_150000_drop_users_studio_id
{
    public function up()
    {
        $db = Application::$app->db;

        // Junction table for staff -> studio links.
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS staff (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            studio_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_studio_user (studio_id, user_id)
        )");

        // Move existing staff links across before dropping the column.
        // Owners are skipped — they are already linked via `studios.user_id`.
        $rows = $db->fetchAll("
            SELECT u.id, u.studio_id FROM users u
            WHERE u.studio_id IS NOT NULL AND u.studio_id > 0
              AND NOT EXISTS (SELECT 1 FROM studios s WHERE s.user_id = u.id)
        ");
        foreach ($rows as $r) {
            $exists = $db->fetchOne("SELECT id FROM staff WHERE studio_id = ? AND user_id = ?", [(int)$r['studio_id'], (int)$r['id']]);
            if (!$exists) {
                $db->table('staff')->insert([
                    'uuid' => uniqid('stf-', true),
                    'studio_id' => (int)$r['studio_id'],
                    'user_id' => (int)$r['id'],
                ]);
            }
        }

        $db->pdo->exec("ALTER TABLE users DROP COLUMN studio_id");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN studio_id INT NULL");

        $rows = $db->fetchAll("SELECT user_id, studio_id FROM staff");
        foreach ($rows as $r) {
            $db->pdo->exec(
                "UPDATE users SET studio_id = " . (int)$r['studio_id'] . " WHERE id = " . (int)$r['user_id']
            );
        }

        $db->pdo->exec("DROP TABLE staff");
    }
}
