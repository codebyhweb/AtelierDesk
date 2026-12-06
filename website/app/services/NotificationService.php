<?php

namespace app\services;

/**
 * Central notification engine.
 *
 * Fires events across in-app / email / push channels gated by per-event
 * preferences (stored as JSON on `studios.notification_prefs`), and runs
 * scheduled alerts (delivery tomorrow, overdue orders, low stock) for cron.
 */
class NotificationService
{
    public const EVENTS = [
        'order_created'      => ['label' => 'New order',          'in_app' => true, 'email' => true,  'push' => true],
        'payment_received'   => ['label' => 'Payment received',   'in_app' => true, 'email' => true,  'push' => true],
        'customer_new'       => ['label' => 'New customer',       'in_app' => true, 'email' => false, 'push' => false],
        'customers_imported' => ['label' => 'Customers imported', 'in_app' => true, 'email' => false, 'push' => false],
        'delivery_reminder'  => ['label' => 'Delivery reminder',  'in_app' => true, 'email' => true,  'push' => true],
        'order_overdue'      => ['label' => 'Order overdue',      'in_app' => true, 'email' => true,  'push' => true],
        'inventory_low'      => ['label' => 'Low stock',          'in_app' => true, 'email' => true,  'push' => true],
    ];

    /** Final statuses that should never be alerted about. */
    private const FINAL_STATUSES = ['completed', 'delivered', 'cancelled'];

    public static function eventDefaults(string $event): array
    {
        $d = self::EVENTS[$event]
            ?? ['label' => ucfirst(str_replace('_', ' ', $event)), 'in_app' => true, 'email' => false, 'push' => false];
        return [
            'in_app' => (bool)$d['in_app'],
            'email' => (bool)$d['email'],
            'push' => (bool)$d['push'],
        ];
    }

    /** The full preference map for a studio (defaults merged over stored values). */
    public static function prefs(int $studioId): array
    {
        $studio = app()->db->table('studios')->find($studioId);
        $stored = [];
        if ($studio && !empty($studio['notification_prefs'])) {
            $decoded = json_decode($studio['notification_prefs'], true);
            if (is_array($decoded)) {
                $stored = $decoded;
            }
        }

        $out = [];
        foreach (array_keys(self::EVENTS) as $event) {
            $p = $stored[$event] ?? [];
            $out[$event] = array_merge(self::eventDefaults($event), $p);
        }
        return $out;
    }

    public static function savePrefs(int $studioId, array $prefs): void
    {
        $clean = [];
        foreach (array_keys(self::EVENTS) as $event) {
            $p = $prefs[$event] ?? [];
            $clean[$event] = [
                'in_app' => !empty($p['in_app']),
                'email' => !empty($p['email']),
                'push' => !empty($p['push']),
            ];
        }
        app()->db->table('studios')->where('id', $studioId)->update([
            'notification_prefs' => json_encode($clean),
        ]);
    }

    /**
     * Fire an event across every enabled channel.
     *
     * @param array $data optional entity link/dedupe info:
     *                    ['key'=>..., 'entity_type'=>..., 'entity_uuid'=>...]
     */
    public static function fire(int $studioId, string $event, string $title, string $message, array $data = []): void
    {
        $p = (self::prefs($studioId)[$event] ?? self::eventDefaults($event));

        if (!empty($p['in_app'])) {
            self::insertInApp($studioId, $event, $title, $message, $data);
        }
        if (!empty($p['email'])) {
            self::sendEventEmail($studioId, $event, $title, $message);
        }
        if (!empty($p['push'])) {
            self::sendPush($studioId, $title, $message, $data);
        }
    }

    // ---- channels ----

    private static function insertInApp(int $studioId, string $event, string $title, string $message, array $data): void
    {
        app()->db->table('notifications')->insert([
            'uuid' => self::uuid(),
            'studio_id' => $studioId,
            'title' => $title,
            'message' => $message,
            'type' => $event,
            'data' => json_encode($data),
        ]);
    }

    private static function sendEventEmail(int $studioId, string $event, string $title, string $message): void
    {
        $studio = app()->db->table('studios')->find($studioId);
        $to = $studio['email'] ?? '';
        if ($to === '') {
            return;
        }
        $appUrl = env('APP_URL', 'https://atelierdesk.hwebtechnologies.com');
        $content = \core\EmailTemplate::loadView('notification', [
            'event_label' => self::EVENTS[$event]['label'] ?? ucfirst(str_replace('_', ' ', $event)),
            'title' => $title,
            'message' => $message,
            'studio_name' => $studio['name'] ?? 'your studio',
        ]);
        mailer()->sendBranded(
            $to,
            $title . ' — AtelierDesk',
            $title,
            $content,
            'Open AtelierDesk',
            $appUrl . '/app/dashboard'
        );
    }

    /** Send a push notification to every device registered for the studio. */
    public static function sendPush(int $studioId, string $title, string $body, array $data = []): void
    {
        $tokens = app()->db->query(
            "SELECT token FROM push_tokens WHERE studio_id = ?",
            [$studioId]
        )->fetchAll();
        $expoTokens = array_column($tokens, 'token');
        if (count($expoTokens) === 0) {
            return;
        }

        $payload = [
            'title' => $title,
            'body' => $body,
            'sound' => 'default',
            'priority' => 'high',
        ];
        if (!empty($data['entity_type']) && !empty($data['entity_uuid'])) {
            $payload['data'] = ['type' => $data['entity_type'], 'uuid' => $data['entity_uuid']];
        }

        // Expo accepts up to 100 tokens per request.
        foreach (array_chunk($expoTokens, 100) as $chunk) {
            $messages = [];
            foreach ($chunk as $token) {
                $messages[] = $payload + ['to' => $token];
            }
            self::postExpo($messages);
        }
    }

    private static function postExpo(array $messages): void
    {
        $ch = curl_init('https://exp.host/--/api/v2/push/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($messages),
            CURLOPT_TIMEOUT => 15,
        ]);
        $resp = curl_exec($ch);
        curl_close($ch);
        if ($resp === false) {
            error_log('NotificationService: Expo push request failed.');
        }
    }

    // ---- scheduled alerts (cron) ----

    /** Run scheduled alerts for every studio. Returns a per-event count. */
    public static function runScheduledAlerts(): array
    {
        $report = ['delivery_reminder' => 0, 'order_overdue' => 0, 'inventory_low' => 0];
        $studios = app()->db->table('studios')->get();

        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $statusIn = implode(',', array_map(fn($s) => app()->db->pdo->quote($s), self::FINAL_STATUSES));

        foreach ($studios as $studio) {
            $sid = (int)$studio['id'];

            // Deliveries due tomorrow.
            $due = app()->db->query(
                "SELECT * FROM orders WHERE studio_id = ? AND due_date = ?
                 AND status NOT IN ({$statusIn})",
                [$sid, $tomorrow]
            )->fetchAll();
            foreach ($due as $o) {
                if (self::alreadyFired($sid, 'delivery_reminder', 'order:' . $o['uuid'], $today)) {
                    continue;
                }
                self::fire(
                    $sid,
                    'delivery_reminder',
                    'Delivery tomorrow',
                    'Order ' . ($o['order_number'] ?? $o['uuid']) . ' is due tomorrow.',
                    ['key' => 'order:' . $o['uuid'], 'entity_type' => 'order', 'entity_uuid' => $o['uuid']]
                );
                $report['delivery_reminder']++;
            }

            // Overdue orders with an unpaid balance.
            $overdue = app()->db->query(
                "SELECT * FROM orders WHERE studio_id = ? AND due_date IS NOT NULL AND due_date < ?
                 AND status NOT IN ({$statusIn}) AND total_amount - amount_paid > 0.01",
                [$sid, $today]
            )->fetchAll();
            foreach ($overdue as $o) {
                if (self::alreadyFired($sid, 'order_overdue', 'order:' . $o['uuid'], $today)) {
                    continue;
                }
                self::fire(
                    $sid,
                    'order_overdue',
                    'Order overdue',
                    'Order ' . ($o['order_number'] ?? $o['uuid']) . ' is past its due date.',
                    ['key' => 'order:' . $o['uuid'], 'entity_type' => 'order', 'entity_uuid' => $o['uuid']]
                );
                $report['order_overdue']++;
            }

            // Low stock.
            $low = app()->db->query(
                "SELECT * FROM inventory WHERE studio_id = ? AND minimum_stock > 0 AND quantity <= minimum_stock",
                [$sid]
            )->fetchAll();
            foreach ($low as $it) {
                if (self::alreadyFired($sid, 'inventory_low', 'item:' . $it['uuid'], $today)) {
                    continue;
                }
                self::fire(
                    $sid,
                    'inventory_low',
                    'Low stock',
                    '"' . $it['name'] . '" is low (' . $it['quantity'] . ' ' . ($it['unit'] ?? 'units') . ' left).',
                    ['key' => 'item:' . $it['uuid'], 'entity_type' => 'inventory', 'entity_uuid' => $it['uuid']]
                );
                $report['inventory_low']++;
            }
        }

        return $report;
    }

    /** True when an identical alert (same event + key) already fired today. */
    private static function alreadyFired(int $studioId, string $event, string $key, string $date): bool
    {
        $needle = '"key":"' . $key . '"';
        $row = app()->db->query(
            "SELECT id FROM notifications
             WHERE studio_id = ? AND type = ? AND data LIKE ? AND DATE(created_at) = ?
             LIMIT 1",
            [$studioId, $event, '%' . $needle . '%', $date]
        )->fetch();
        return (bool)$row;
    }

    private static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
