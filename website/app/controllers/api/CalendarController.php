<?php

namespace app\controllers\api;

use app\services\DataFormatter;

class CalendarController extends ApiController
{
    /**
     * GET /api/calendar — deliveries grouped by range + staff tasks.
     *
     * Returns: today, tomorrow, week, month (dots), overdue, tasks, staff.
     */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->success($this->emptyPayload());
        }

        $db = app()->db;
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));

        $orders = $db->query(
            "SELECT o.uuid, o.description, o.garment_type, o.order_number, o.due_date, o.status,
                    c.name AS customer_name
             FROM orders o LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ? AND o.due_date IS NOT NULL
             ORDER BY o.due_date ASC",
            [$studioId]
        )->fetchAll();

        $active = array_values(array_filter(
            $orders,
            fn($o) => !DataFormatter::isOrderFinal((string)($o['status'] ?? ''))
        ));

        $item = fn($o) => trim((string)($o['description'] ?? '')) !== ''
            ? $o['description']
            : ($o['garment_type'] ?? 'Order');

        $row = function ($o) use ($item) {
            return [
                'uuid' => $o['uuid'],
                'customer' => $o['customer_name'] ?? 'Customer',
                'item' => $item($o),
                'order_number' => $o['order_number'] ?? null,
                'due' => $o['due_date'],
                'status' => $o['status'] ?? 'pending',
            ];
        };

        $todayList = [];
        $tomorrowList = [];
        $weekList = [];
        $monthDots = [];
        $overdueList = [];
        foreach ($active as $o) {
            $due = (string)$o['due_date'];
            if ($due < $today) {
                $overdueList[] = $row($o);
                continue;
            }
            if ($due === $today) {
                $todayList[] = $row($o);
            }
            if ($due === $tomorrow) {
                $tomorrowList[] = $row($o);
            }
            if ($due >= $weekStart && $due <= $weekEnd) {
                $weekList[] = $row($o);
            }
            $monthDots[$due] = ($monthDots[$due] ?? 0) + 1;
        }

        // Staff tasks
        $tasks = $db->query(
            "SELECT t.uuid, t.title, t.status, t.deadline, u.first_name, u.last_name
             FROM tasks t LEFT JOIN users u ON u.id = t.assigned_to
             WHERE t.studio_id = ?
             ORDER BY t.deadline ASC, t.created_at DESC",
            [$studioId]
        )->fetchAll();
        $taskRows = [];
        foreach ($tasks as $t) {
            $assignee = trim(($t['first_name'] ?? '') . ' ' . ($t['last_name'] ?? ''));
            $taskRows[] = [
                'id' => $t['uuid'] ?? (string)$t['id'],
                'title' => $t['title'],
                'status' => $t['status'] ?? 'pending',
                'deadline' => $t['deadline'],
                'assignee' => $assignee !== '' ? $assignee : 'Unassigned',
            ];
        }

        // Staff list for filters
        $staffRows = $db->query(
            "SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) AS name
             FROM staff s JOIN users u ON u.id = s.user_id
             WHERE s.studio_id = ? ORDER BY name ASC",
            [$studioId]
        )->fetchAll();
        $staff = [];
        foreach ($staffRows as $s) {
            $staff[] = ['id' => (int)$s['id'], 'name' => $s['name']];
        }

        return $this->success([
            'today' => $todayList,
            'tomorrow' => $tomorrowList,
            'week' => $weekList,
            'month' => $monthDots,
            'overdue' => $overdueList,
            'tasks' => $taskRows,
            'staff' => $staff,
        ]);
    }

    private function emptyPayload(): array
    {
        return [
            'today' => [],
            'tomorrow' => [],
            'week' => [],
            'month' => [],
            'overdue' => [],
            'tasks' => [],
            'staff' => [],
        ];
    }
}
