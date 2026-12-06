<?php

namespace app\controllers\app;

use app\services\NotificationService;

/**
 * Public cron endpoints, guarded by the CRON_KEY env value.
 */
class CronController extends \core\Controller
{
    /** GET /cron/notifications?key=... — run scheduled alerts. */
    public function notifications()
    {
        $key = env('CRON_KEY', '');
        if ($key === '' || ($_GET['key'] ?? '') !== $key) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Forbidden.']);
            exit;
        }

        header('Content-Type: application/json');
        $report = NotificationService::runScheduledAlerts();
        echo json_encode(['success' => true, 'report' => $report]);
        exit;
    }
}
