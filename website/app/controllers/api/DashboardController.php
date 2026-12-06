<?php

namespace app\controllers\api;

use app\services\DataFormatter;

class DashboardController extends ApiController
{
    /** GET /api/dashboard — stats, recent orders and today's schedule. */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $empty = [
            'user' => ['first_name' => $user['first_name'] ?? ''],
            'studio' => null,
            'stats' => [
                'today_orders' => 0,
                'pending_deliveries' => 0,
                'completed_orders' => 0,
                'customers_count' => 0,
                'revenue_month' => 0,
                'revenue_last_month' => 0,
                'revenue_change_pct' => 0,
                'outstanding_balance' => 0,
                'outstanding_clients' => 0,
                'due_this_week' => 0,
                'overdue' => 0,
                'active_orders' => 0,
            ],
            'recent_orders' => [],
            'schedule' => [],
            'recent_payments' => [],
            'calendar' => [],
            'notifications' => [],
            'due_orders' => [],
        ];

        if ($studioId <= 0) {
            return $this->success($empty);
        }

        $db = app()->db;
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $prevMonthStart = date('Y-m-01', strtotime('first day of last month'));
        $prevMonthEnd = date('Y-m-t', strtotime('last day of last month'));

        $orders = $db->query(
            "SELECT o.*, c.name AS customer_name FROM orders o
             LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ?",
            [$studioId]
        )->fetchAll();

        $active = [];
        foreach ($orders as $o) {
            if (DataFormatter::isOrderFinal((string)($o['status'] ?? ''))) {
                continue;
            }
            $active[] = $o;
        }

        $dueThisWeek = 0;
        $overdue = 0;
        $todayOrders = 0;
        $pendingDeliveries = 0;
        foreach ($active as $o) {
            $due = $o['due_date'] ?? null;
            if ($due) {
                if ($due >= $weekStart && $due <= $weekEnd) {
                    $dueThisWeek++;
                }
                if ($due < $today) {
                    $overdue++;
                } elseif ($due === $today) {
                    $todayOrders++;
                } else {
                    $pendingDeliveries++;
                }
            }
        }

        $payments = $db->query(
            "SELECT p.amount FROM payments p WHERE p.created_at >= ? AND p.created_at <= ?",
            [$monthStart, $monthEnd]
        )->fetchAll();
        $revenueMonth = array_sum(array_column($payments, 'amount'));

        $prevPayments = $db->query(
            "SELECT p.amount FROM payments p WHERE p.created_at >= ? AND p.created_at <= ?",
            [$prevMonthStart, $prevMonthEnd]
        )->fetchAll();
        $revenuePrev = array_sum(array_column($prevPayments, 'amount'));

        $changePct = $revenuePrev > 0
            ? (int)round((($revenueMonth - $revenuePrev) / $revenuePrev) * 100)
            : ($revenueMonth > 0 ? 100 : 0);

        $outstanding = 0.0;
        $clients = [];
        foreach ($active as $o) {
            $bal = (float)$o['total_amount'] - (float)$o['amount_paid'];
            if ($bal > 0.01) {
                $outstanding += $bal;
                $clients[(int)$o['customer_id']] = true;
            }
        }

        $customersCount = (int)$db->query(
            "SELECT COUNT(*) AS n FROM customers c
             WHERE c.studio_id = ? AND (c.is_archived IS NULL OR c.is_archived = 0)",
            [$studioId]
        )->fetch()['n'];

        $completedOrders = (int)$db->query(
            "SELECT COUNT(*) AS n FROM orders o
             WHERE o.studio_id = ? AND o.status IN ('delivered', 'completed')
             AND o.created_at >= ? AND o.created_at <= ?",
            [$studioId, $monthStart, $monthEnd]
        )->fetch()['n'];

        // Most recently created active orders, newest first.
        usort($active, fn($a, $b) => strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? '')));
        $recent = array_slice(array_map([DataFormatter::class, 'formatOrder'], $active), 0, 5);

        // Today's schedule: active orders with a due date from today onwards.
        $upcoming = array_values(array_filter(
            $active,
            fn($o) => !empty($o['due_date']) && $o['due_date'] >= $today
        ));
        usort($upcoming, fn($a, $b) => strcmp((string)$a['due_date'], (string)$b['due_date']));
        $schedule = array_slice(array_map([DataFormatter::class, 'formatScheduleItem'], $upcoming), 0, 4);

        // Recent payments (newest first).
        $recentPayments = $db->query(
            "SELECT p.*, o.description AS order_desc, c.name AS customer_name
             FROM payments p
             LEFT JOIN orders o ON o.id = p.order_id
             LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ?
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT 4",
            [$studioId]
        )->fetchAll();
        $paymentsOut = [];
        foreach ($recentPayments as $p) {
            $method = ucfirst(str_replace('_', ' ', strtolower((string)($p['payment_method'] ?? 'payment'))));
            $orderDesc = trim((string)($p['order_desc'] ?? ''));
            $paymentsOut[] = [
                'id' => $p['uuid'] ?? (string)$p['id'],
                'label' => $p['customer_name'] ?? 'Payment',
                'sub' => $method . ($orderDesc !== '' ? ' · ' . $orderDesc : ''),
                'amount' => (float)$p['amount'],
                'kind' => 'in',
                'created_at' => $p['created_at'] ?? null,
            ];
        }

        // Calendar dots: dates with active orders due.
        $dueDates = [];
        foreach ($active as $o) {
            if (!empty($o['due_date'])) {
                $d = $o['due_date'];
                $dueDates[$d] = ($dueDates[$d] ?? 0) + 1;
            }
        }
        $calendar = [];
        foreach ($dueDates as $date => $count) {
            $calendar[] = ['date' => $date, 'count' => $count];
        }

        // Notifications (newest first).
        $notifications = $db->query(
            "SELECT * FROM notifications WHERE studio_id = ? ORDER BY created_at DESC, id DESC LIMIT 4",
            [$studioId]
        )->fetchAll();
        $notifsOut = [];
        foreach ($notifications as $n) {
            $notifsOut[] = [
                'id' => $n['uuid'] ?? (string)$n['id'],
                'title' => $n['title'],
                'message' => $n['message'],
                'type' => $n['type'] ?? 'system',
                'is_read' => (bool)$n['is_read'],
                'created_at' => $n['created_at'] ?? null,
            ];
        }

        return $this->success([
            'user' => ['first_name' => $user['first_name'] ?? ''],
            'studio' => $db->table('studios')->find($studioId),
            'stats' => [
                'today_orders' => $todayOrders,
                'pending_deliveries' => $pendingDeliveries,
                'completed_orders' => $completedOrders,
                'customers_count' => $customersCount,
                'revenue_month' => round($revenueMonth, 2),
                'revenue_last_month' => round($revenuePrev, 2),
                'revenue_change_pct' => $changePct,
                'outstanding_balance' => round($outstanding, 2),
                'outstanding_clients' => count($clients),
                'due_this_week' => $dueThisWeek,
                'overdue' => $overdue,
                'active_orders' => count($active),
            ],
            'recent_orders' => $recent,
            'schedule' => $schedule,
            'recent_payments' => $paymentsOut,
            'calendar' => $calendar,
            'notifications' => $notifsOut,
            'due_orders' => array_map([DataFormatter::class, 'formatOrder'], $active),
        ]);
    }
}
