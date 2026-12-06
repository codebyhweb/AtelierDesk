<?php
namespace app\controllers\app;

use core\Request;
use core\Application;

class SecurityController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $user = app()->user;
        $db = app()->db;

        // Fetch Logs
        $loginHistory = $db->fetchAll("SELECT * FROM login_history WHERE user_id = {$user->id} ORDER BY created_at DESC LIMIT 10");
        $activityLogs = $db->fetchAll("SELECT a.*, u.first_name, u.last_name FROM activity_logs a JOIN users u ON a.user_id = u.id WHERE a.studio_id = {$studio['id']} ORDER BY a.created_at DESC LIMIT 15");

        return $this->render('app/settings/security', [
            'title' => 'Security Settings - AtelierDesk',
            'studio' => $studio,
            'user' => $user,
            'loginHistory' => $loginHistory,
            'activityLogs' => $activityLogs
        ]);
    }

    public function updatePassword(Request $request)
    {
        $this->requireAuth();
        $user = app()->user;
        $db = app()->db;
        $body = $request->getBody();

        $current = $body['current_password'] ?? '';
        $new = $body['new_password'] ?? '';
        $confirm = $body['confirm_password'] ?? '';

        if (!password_verify($current, $user->password)) {
            session()->setFlash('error', 'Incorrect current password.');
            header('Location: /app/settings/security');
            exit;
        }

        if ($new !== $confirm) {
            session()->setFlash('error', 'New passwords do not match.');
            header('Location: /app/settings/security');
            exit;
        }

        if (strlen($new) < 8) {
            session()->setFlash('error', 'Password must be at least 8 characters long.');
            header('Location: /app/settings/security');
            exit;
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        $db->pdo->exec("UPDATE users SET password = ".$db->pdo->quote($hash)." WHERE id = {$user->id}");

        $this->logActivity('Changed Password', 'User updated their account password.');

        session()->setFlash('success', 'Password updated successfully.');
        header('Location: /app/settings/security');
        exit;
    }

    public function toggle2FA(Request $request)
    {
        $this->requireAuth();
        $user = app()->user;
        $db = app()->db;
        $body = $request->getBody();

        $enable = isset($body['enable_2fa']) ? 1 : 0;
        
        $db->pdo->exec("UPDATE users SET two_factor_enabled = {$enable} WHERE id = {$user->id}");
        
        if ($enable) {
            $this->logActivity('Enabled 2FA', 'User turned on Two-Factor Authentication.');
            session()->setFlash('success', 'Two-Factor Authentication is now ENABLED. (Note: This is a simulated prototype feature).');
        } else {
            $this->logActivity('Disabled 2FA', 'User turned off Two-Factor Authentication.');
            session()->setFlash('success', 'Two-Factor Authentication has been disabled.');
        }

        header('Location: /app/settings/security');
        exit;
    }
}
