<?php

namespace app\controllers\api;

use app\services\DataFormatter;
use core\Request;

class OrdersController extends ApiController
{
    /** Order lifecycle stages (create + status updates must use these). */
    private const LIFECYCLE = [
        'draft', 'measurements_taken', 'fabric_received', 'cutting', 'sewing',
        'first_fitting', 'alterations', 'quality_check', 'ready_for_pickup',
        'delivered', 'completed', 'cancelled', 'overdue',
    ];

    /** POST /api/orders — create an order (generates order number). */
    public function store(Request $request)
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

        $customerUuid = trim((string)($body['customer_id'] ?? ''));
        $customer = app()->db->table('customers')->where('uuid', $customerUuid)->where('studio_id', $studioId)->first();
        if (!$customer) {
            return $this->error('Please choose a customer.', 422);
        }

        $garment = trim((string)($body['garment_type'] ?? ''));
        if ($garment === '') {
            return $this->error('Garment type is required.', 422);
        }

        $quantity = max(1, (int)($body['quantity'] ?? 1));
        $description = trim((string)($body['description'] ?? ''));
        $dueDate = trim((string)($body['due_date'] ?? ''));
        $priority = strtolower(trim((string)($body['priority'] ?? 'normal')));
        if (!in_array($priority, ['low', 'normal', 'high', 'urgent'], true)) {
            $priority = 'normal';
        }
        $assignedStaff = trim((string)($body['assigned_staff'] ?? ''));
        $price = round((float)($body['estimated_price'] ?? 0), 2);
        $deposit = round((float)($body['deposit'] ?? 0), 2);
        if ($deposit > $price) {
            $deposit = $price;
        }
        $instructions = trim((string)($body['special_instructions'] ?? ''));
        $status = strtolower(trim((string)($body['status'] ?? 'draft')));
        if (!in_array($status, self::LIFECYCLE, true)) {
            $status = 'draft';
        }

        $next = (int)app()->db->query("SELECT COALESCE(MAX(id), 0) + 1 AS n FROM orders")->fetch()['n'];
        $orderNumber = 'SF-' . date('ymd') . '-' . str_pad((string)$next, 3, '0', STR_PAD_LEFT);

        $uuid = $this->uuid();
        app()->db->table('orders')->insert([
            'uuid' => $uuid,
            'studio_id' => $studioId,
            'customer_id' => $customer['id'],
            'description' => $description,
            'total_amount' => $price,
            'amount_paid' => $deposit,
            'status' => $status,
            'due_date' => $dueDate !== '' ? $dueDate : null,
            'order_number' => $orderNumber,
            'garment_type' => $garment,
            'quantity' => $quantity,
            'priority' => $priority,
            'assigned_staff' => $assignedStaff,
            'special_instructions' => $instructions,
        ]);

        $created = app()->db->table('orders')->where('uuid', $uuid)->first();
        $created['customer_name'] = $customer['name'];

        \app\services\NotificationService::fire(
            $studioId,
            'order_created',
            'Order created',
            $orderNumber . ' — ' . $customer['name'] . ', ' . $garment . ' (₦' . number_format($price) . ').',
            ['entity_type' => 'order', 'entity_uuid' => $uuid]
        );

        return $this->success(['order' => $this->serializeDetail($created)], 'Order created.', 201);
    }

    /** GET /api/orders/{uuid} — order detail incl. lifecycle status. */
    public function show($request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $order = app()->db->query(
            "SELECT o.*, c.name AS customer_name, c.phone AS customer_phone
             FROM orders o LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.uuid = ? AND o.studio_id = ?",
            [$uuid, $studioId]
        )->fetch();

        if (!$order) {
            return $this->error('Order not found.', 404);
        }

        return $this->success(['order' => $this->serializeDetail($order)]);
    }

    /** POST /api/orders/{uuid}/status — advance/update the lifecycle stage. */
    public function updateStatus(Request $request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $order = app()->db->table('orders')->where('uuid', $uuid)->where('studio_id', $studioId)->first();
        if (!$order) {
            return $this->error('Order not found.', 404);
        }

        $body = $request->getBody();
        $status = strtolower(trim((string)($body['status'] ?? '')));
        if (!in_array($status, self::LIFECYCLE, true)) {
            return $this->error('Invalid order status.', 422);
        }

        app()->db->table('orders')->where('id', $order['id'])->update(['status' => $status]);

        $updated = app()->db->query(
            "SELECT o.*, c.name AS customer_name, c.phone AS customer_phone
             FROM orders o LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.id = ?",
            [$order['id']]
        )->fetch();

        return $this->success(['order' => $this->serializeDetail($updated)], 'Order status updated.');
    }

    private function serializeDetail(array $order): array
    {
        $base = DataFormatter::formatOrder($order);
        $base['lifecycle'] = strtolower(trim((string)($order['status'] ?? 'draft')));
        $base['customer_phone'] = $order['customer_phone'] ?? null;
        $base['assigned_staff'] = $order['assigned_staff'] ?? null;
        $base['special_instructions'] = $order['special_instructions'] ?? null;
        return $base;
    }

    /** GET /api/orders?status=Sewing&q=... */
    public function index(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        if ($studioId <= 0) {
            return $this->success(['orders' => [], 'counts' => ['active' => 0, 'overdue' => 0]]);
        }

        $status = strtolower(trim((string)($_GET['status'] ?? '')));
        $q = strtolower(trim((string)($_GET['q'] ?? '')));
        $today = date('Y-m-d');

        $orders = app()->db->query(
            "SELECT o.*, c.name AS customer_name FROM orders o
             LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ?
             ORDER BY o.due_date ASC",
            [$studioId]
        )->fetchAll();

        $active = [];
        foreach ($orders as $o) {
            if (!DataFormatter::isOrderFinal((string)($o['status'] ?? ''))) {
                $active[] = $o;
            }
        }

        $overdueCount = 0;
        foreach ($active as $o) {
            if (!empty($o['due_date']) && $o['due_date'] < $today) {
                $overdueCount++;
            }
        }

        $result = [];
        foreach ($active as $o) {
            $formatted = DataFormatter::formatOrder($o);
            if ($status !== '' && strtolower($formatted['status']) !== $status) {
                continue;
            }
            if ($q !== '') {
                $hay = strtolower($formatted['customer'] . ' ' . $formatted['item']);
                if (strpos($hay, $q) === false) {
                    continue;
                }
            }
            $result[] = $formatted;
        }

        return $this->success([
            'orders' => $result,
            'counts' => ['active' => count($active), 'overdue' => $overdueCount],
        ]);
    }
}
