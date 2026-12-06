<?php

namespace app\controllers\api;

use core\Request;
use app\services\DataFormatter;

class PaymentsController extends ApiController
{
    /** Accepted payment methods. */
    private const METHODS = ['cash', 'bank_transfer', 'pos', 'card', 'mobile_money', 'wallet'];

    /** GET /api/payments — stats, per-order tracking and transaction history. */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $empty = [
            'payments' => [],
            'orders' => [],
            'stats' => ['collected_month' => 0, 'outstanding' => 0, 'deposits' => 0],
        ];

        if ($studioId <= 0) {
            return $this->success($empty);
        }

        $db = app()->db;

        $payments = $db->query(
            "SELECT p.*, o.description AS order_desc, o.order_number, o.customer_id, c.name AS customer_name
             FROM payments p
             LEFT JOIN orders o ON o.id = p.order_id
             LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ?
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT 50",
            [$studioId]
        )->fetchAll();

        $transactions = [];
        foreach ($payments as $p) {
            $method = ucfirst(str_replace('_', ' ', strtolower((string)($p['payment_method'] ?? 'payment'))));
            $orderDesc = trim((string)($p['order_desc'] ?? ''));
            $sub = $method . ($orderDesc !== '' ? ' · ' . $orderDesc : ' · Order #' . (int)$p['order_id']);
            $transactions[] = [
                'id' => $p['uuid'] ?? (string)$p['id'],
                'label' => $p['customer_name'] ?? 'Payment',
                'sub' => $sub,
                'amount' => (float)$p['amount'],
                'kind' => 'in',
                'method' => $p['payment_method'] ?? null,
                'receipt_number' => $p['reference_number'] ?? null,
                'created_at' => $p['created_at'] ?? null,
            ];
        }

        $orders = $db->query(
            "SELECT o.uuid, o.description, o.garment_type, o.order_number, o.total_amount,
                    o.amount_paid, o.discount, o.status, c.name AS customer_name
             FROM orders o LEFT JOIN customers c ON c.id = o.customer_id
             WHERE o.studio_id = ?
             ORDER BY o.created_at DESC",
            [$studioId]
        )->fetchAll();

        $orderRows = [];
        $outstanding = 0.0;
        foreach ($orders as $o) {
            $estimated = (float)$o['total_amount'];
            $discount = (float)($o['discount'] ?? 0);
            $paid = (float)$o['amount_paid'];
            $balance = $estimated - $discount - $paid;
            if ($balance > 0.01) {
                $outstanding += $balance;
            }
            if (DataFormatter::isOrderFinal((string)($o['status'] ?? ''))) {
                continue;
            }
            $item = trim((string)($o['description'] ?? '')) !== ''
                ? $o['description']
                : ($o['garment_type'] ?? 'Order');
            $orderRows[] = [
                'uuid' => $o['uuid'],
                'customer_name' => $o['customer_name'] ?? 'Customer',
                'item' => $item,
                'order_number' => $o['order_number'] ?? null,
                'estimated_cost' => $estimated,
                'amount_paid' => $paid,
                'discount' => $discount,
                'balance' => round(max(0, $balance), 2),
                'outstanding' => round(max(0, $balance), 2),
                'status' => $o['status'] ?? 'pending',
            ];
        }

        $monthStart = date('Y-m-01');
        $collectedMonth = (float)$db->query(
            "SELECT COALESCE(SUM(p.amount), 0) AS s FROM payments p
             JOIN orders o ON o.id = p.order_id
             WHERE o.studio_id = ? AND p.created_at >= ?",
            [$studioId, $monthStart]
        )->fetch()['s'];

        $deposits = (float)$db->query(
            "SELECT COALESCE(SUM(p.amount), 0) AS s FROM payments p
             JOIN orders o ON o.id = p.order_id
             WHERE o.studio_id = ? AND p.amount < o.total_amount",
            [$studioId]
        )->fetch()['s'];

        return $this->success([
            'payments' => $transactions,
            'orders' => $orderRows,
            'stats' => [
                'collected_month' => round($collectedMonth, 2),
                'outstanding' => round($outstanding, 2),
                'deposits' => round($deposits, 2),
            ],
        ]);
    }

    /** POST /api/payments — record a payment against an order. */
    public function store(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 400);
        }

        $body = $request->getBody();
        if (!is_array($body)) {
            $body = [];
        }

        $orderUuid = trim((string)($body['order_uuid'] ?? ''));
        $amount = round((float)($body['amount'] ?? 0), 2);
        $method = strtolower(trim((string)($body['method'] ?? '')));
        $note = trim((string)($body['note'] ?? ''));

        if ($orderUuid === '') {
            return $this->error('Order is required.', 422);
        }
        if (!in_array($method, self::METHODS, true)) {
            return $this->error('Choose a valid payment method.', 422);
        }
        if ($amount <= 0) {
            return $this->error('Enter an amount greater than zero.', 422);
        }

        $db = app()->db;
        $order = $db->table('orders')->where('uuid', $orderUuid)->where('studio_id', $studioId)->first();
        if (!$order) {
            return $this->error('Order not found.', 404);
        }

        $estimated = (float)$order['total_amount'];
        $discount = (float)($order['discount'] ?? 0);
        $paid = (float)$order['amount_paid'];
        $balance = $estimated - $discount - $paid;

        if ($amount > $balance + 0.01) {
            return $this->error(
                'Amount exceeds the outstanding balance of ' . number_format(max(0, $balance), 2) . '.',
                422
            );
        }

        // Receipt: unique per payment.
        $receipt = 'RCP-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $db->table('payments')->insert([
            'uuid' => $this->uuid(),
            'order_id' => (int)$order['id'],
            'amount' => $amount,
            'payment_method' => $method,
            'reference_number' => $receipt,
            'notes' => $note !== '' ? $note : null,
        ]);

        $newPaid = $paid + $amount;
        $db->table('orders')->where('id', $order['id'])->update(['amount_paid' => $newPaid]);

        $customer = null;
        if (!empty($order['customer_id'])) {
            $customer = $db->table('customers')->find((int)$order['customer_id']);
        }
        $customerName = $customer['name'] ?? 'Customer';

        // Automatic notification: payment received.
        \app\services\NotificationService::fire(
            $studioId,
            'payment_received',
            'Payment received',
            '₦' . number_format($amount) . ' received from ' . $customerName . ($note !== '' ? " — {$note}" : ''),
            ['entity_type' => 'order', 'entity_uuid' => $orderUuid]
        );

        return $this->success([
            'payment' => [
                'receipt_number' => $receipt,
                'amount' => $amount,
                'method' => $method,
                'order_uuid' => $orderUuid,
                'customer_name' => $customerName,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            'order' => [
                'uuid' => $orderUuid,
                'amount_paid' => round($newPaid, 2),
                'balance' => round(max(0, $estimated - $discount - $newPaid), 2),
            ],
        ], 'Payment recorded. Receipt ' . $receipt . ' issued.', 201);
    }
}

