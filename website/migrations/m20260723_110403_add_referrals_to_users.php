<?php

use core\Application;

class m20260723_110403_add_referrals_to_users
{
    public function up()
    {
        $db = Application::$app->db;
        $sql = "ALTER TABLE users 
                ADD COLUMN referral_code VARCHAR(50) UNIQUE AFTER id,
                ADD COLUMN referred_by INT NULL AFTER referral_code,
                ADD CONSTRAINT fk_user_referred_by FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL";
        $db->pdo->exec($sql);
    }

    public function down()
    {
        $db = Application::$app->db;
        $sql = "ALTER TABLE users 
                DROP FOREIGN KEY fk_user_referred_by,
                DROP COLUMN referred_by,
                DROP COLUMN referral_code";
        $db->pdo->exec($sql);
    }
}
