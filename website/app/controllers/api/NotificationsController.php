<?php

namespace app\controllers\api;

use core\Request;

class NotificationsController extends ApiController
{
    /** GET /api/notifications — full list (unread first) + unread count. */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->success(['notifications' => [], 'unread' => 0]);
        }

        $rows = app()->db->query(
            "SELECT * FROM notifications WHERE studio_id = ?
             ORDER BY is_read ASC, created_at DESC, id DESC LIMIT 100",
            [$studioId]
        )->fetchAll();

        $out = [];
        $unread = 0;
        foreach ($rows as $n) {
            $read = (bool)$n['is_read'];
            if (!$read) {
                $unread++;
            }
            $out[] = [
                'id' => $n['uuid'] ?? (string)$n['id'],
                'title' => $n['title'],
                'message' => $n['message'],
                'type' => $n['type'] ?? 'system',
                'is_read' => $read,
                'created_at' => $n['created_at'] ?? null,
                'data' => json_decode($n['data'] ?? '{}', true) ?: null,
            ];
        }

        return $this->success(['notifications' => $out, 'unread' => $unread]);
    }

    /** GET /api/notification-preferences — events + current per-event prefs. */
    public function preferences()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }

        $events = [];
        foreach (\app\services\NotificationService::EVENTS as $key => $def) {
            $events[$key] = [
                'label' => $def['label'],
                'defaults' => \app\services\NotificationService::eventDefaults($key),
            ];
        }

        return $this->success([
            'events' => $events,
            'preferences' => \app\services\NotificationService::prefs($studioId),
        ]);
    }

    /** POST /api/notification-preferences — save per-event channel toggles. */
    public function savePreferences(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }

        $body = $request->getBody();
        $prefs = is_array($body) ? ($body['preferences'] ?? $body) : [];
        if (!is_array($prefs)) {
            $prefs = [];
        }

        \app\services\NotificationService::savePrefs($studioId, $prefs);

        return $this->success([
            'preferences' => \app\services\NotificationService::prefs($studioId),
        ], 'Notification preferences saved.');
    }

    /** POST /api/push-token — register (or clear) an Expo push token. */
    public function registerPush(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }

        $body = $request->getBody();
        if (!is_array($body)) {
            $body = [];
        }
        $token = trim((string)($body['token'] ?? ''));
        $platform = trim((string)($body['platform'] ?? 'unknown'));

        if ($token === '') {
            return $this->success([], 'Push disabled.');
        }

        // Upsert: remove any existing row with this token, then insert fresh.
        app()->db->table('push_tokens')->where('token', $token)->delete();
        app()->db->table('push_tokens')->insert([
            'uuid' => $this->uuid(),
            'studio_id' => $studioId,
            'user_id' => (int)$user['id'],
            'token' => $token,
            'platform' => $platform !== '' ? $platform : 'unknown',
        ]);

        return $this->success([], 'Push notifications enabled.');
    }

    /** POST /api/notifications/test — send a test alert across enabled channels. */
    public function test()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }

        \app\services\NotificationService::fire(
            $studioId,
            'order_created',
            'Test notification',
            'This is a test alert from AtelierDesk. You’re all set!',
            []
        );

        return $this->success([], 'Test notification sent.');
    }

    /** POST /api/notifications/{uuid}/read — mark a single notification read. */
    public function read($request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        app()->db->table('notifications')
            ->where('uuid', $uuid)
            ->where('studio_id', $studioId)
            ->update(['is_read' => 1]);
        return $this->success([], 'Marked as read.');
    }

    /** POST /api/notifications/read-all — mark everything read. */
    public function readAll()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        app()->db->table('notifications')->where('studio_id', $studioId)->update(['is_read' => 1]);
        return $this->success([], 'All notifications marked as read.');
    }
}
