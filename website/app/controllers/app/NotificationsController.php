<?php
namespace app\controllers\app;

use core\Request;

class NotificationsController extends AppBaseController
{
    /** GET /app/notifications — full notification centre. */
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $notifs = $db->fetchAll(
            "SELECT * FROM notifications WHERE studio_id = ?
             ORDER BY is_read ASC, created_at DESC, id DESC LIMIT 300",
            [$studio['id']]
        );

        $unread = 0;
        foreach ($notifs as &$n) {
            if (empty($n['is_read'])) {
                $unread++;
            }
            $n['data'] = json_decode($n['data'] ?? '{}', true) ?: null;
            $n['time_ago'] = $this->timeAgo($n['created_at'] ?? null);
        }

        return $this->render('app/notifications', [
            'title' => 'Notifications - AtelierDesk App',
            'studio' => $studio,
            'notifications' => $notifs,
            'unread' => $unread,
        ]);
    }

    public function markAsRead(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $db->pdo->exec("UPDATE notifications SET is_read = 1 WHERE studio_id = {$studio['id']} AND is_read = 0");
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    private function timeAgo($datetime): string
    {
        if (!$datetime) {
            return '';
        }
        $diff = time() - strtotime($datetime);
        if ($diff < 60) {
            return 'just now';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . 'm ago';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . 'h ago';
        }
        if ($diff < 604800) {
            return floor($diff / 86400) . 'd ago';
        }
        return date('M j', strtotime($datetime));
    }
}
