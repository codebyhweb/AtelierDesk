<?php

namespace app\controllers\api;

use core\Request;
use app\services\DataFormatter;

class CustomersController extends ApiController
{
    /** GET /api/customers — active customers for the studio. */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        if ($studioId <= 0) {
            return $this->success(['customers' => []]);
        }

        $customers = app()->db->query(
            "SELECT c.* FROM customers c
             WHERE c.studio_id = ? AND (c.is_archived IS NULL OR c.is_archived = 0)
             ORDER BY c.name ASC",
            [$studioId]
        )->fetchAll();

        return $this->success([
            'customers' => $this->formatCustomers($customers, $studioId),
        ]);
    }

    /** GET /api/customers/{uuid} — one customer profile (incl. archived). */
    public function show($request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $customer = app()->db->table('customers')
            ->where('uuid', $uuid)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }

        $formatted = $this->formatCustomers([$customer], $studioId);
        return $this->success(['customer' => $formatted[0]]);
    }

    /** POST /api/customers — create a customer. */
    public function store(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 400);
        }

        $data = $this->validatedInput($request->getBody());
        if ($data === null) {
            return $this->error('Customer name is required.', 422);
        }

        $db = app()->db;
        $customerUuid = $this->uuid();
        $db->table('customers')->insert(array_merge($data, [
            'uuid' => $customerUuid,
            'studio_id' => $studioId,
            'is_archived' => 0,
            'measurements' => '{}',
        ]));

        $customer = $db->table('customers')->find((int)$db->lastInsertId());
        $formatted = $this->formatCustomers([$customer], $studioId);

        \app\services\NotificationService::fire(
            $studioId,
            'customer_new',
            'New customer',
            $data['name'] . ' has been added to your database.',
            ['entity_type' => 'customer', 'entity_uuid' => $customerUuid]
        );

        return $this->success(['customer' => $formatted[0]], 'Customer added successfully.', 201);
    }

    /** PUT /api/customers/{uuid} — update a customer. */
    public function update(Request $request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $customer = app()->db->table('customers')
            ->where('uuid', $uuid)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }

        $data = $this->validatedInput($request->getBody());
        if ($data === null) {
            return $this->error('Customer name is required.', 422);
        }

        app()->db->table('customers')->where('id', $customer['id'])->update($data);

        $updated = app()->db->table('customers')->find((int)$customer['id']);
        $formatted = $this->formatCustomers([$updated], $studioId);
        return $this->success(['customer' => $formatted[0]], 'Customer updated successfully.');
    }

    /** POST /api/customers/{uuid}/archive — soft-delete a customer. */
    public function archive($request, $uuid)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();

        $customer = app()->db->table('customers')
            ->where('uuid', $uuid)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }

        app()->db->table('customers')->where('id', $customer['id'])->update(['is_archived' => 1]);
        return $this->success([], 'Customer archived.');
    }

    /** POST /api/customers/import — bulk import [{name, phone, email, address}]. */
    public function importCustomers(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 400);
        }

        $body = $request->getBody();
        $rows = $body['customers'] ?? [];
        if (!is_array($rows) || count($rows) === 0) {
            return $this->error('Provide a list of customers to import.', 422);
        }

        $db = app()->db;
        $imported = 0;
        $skipped = 0;
        foreach ($rows as $row) {
            $name = trim((string)($row['name'] ?? ''));
            if ($name === '') {
                $skipped++;
                continue;
            }
            $db->table('customers')->insert([
                'uuid' => $this->uuid(),
                'studio_id' => $studioId,
                'name' => $name,
                'phone' => $this->nullIfEmpty($row['phone'] ?? null),
                'email' => $this->nullIfEmpty($row['email'] ?? null),
                'address' => $this->nullIfEmpty($row['address'] ?? null),
                'country' => $this->nullIfEmpty($row['country'] ?? null),
                'state' => $this->nullIfEmpty($row['state'] ?? null),
                'is_archived' => 0,
                'measurements' => '{}',
            ]);
            $imported++;
        }

        if ($imported > 0) {
            \app\services\NotificationService::fire(
                $studioId,
                'customers_imported',
                'Customers imported',
                $imported . ' customer(s) imported.',
                []
            );
        }

        return $this->success([
            'imported' => $imported,
            'skipped' => $skipped,
        ], "{$imported} customer(s) imported.");
    }

    // ---- helpers ----

    /** Name required; other fields optional. Returns null when the name is missing. */
    private function validatedInput(array $body): ?array
    {
        $name = trim((string)($body['name'] ?? ''));
        if ($name === '') {
            return null;
        }
        return [
            'name' => $name,
            'phone' => $this->nullIfEmpty($body['phone'] ?? null),
            'email' => $this->nullIfEmpty($body['email'] ?? null),
            'address' => $this->nullIfEmpty($body['address'] ?? null),
            'country' => $this->nullIfEmpty($body['country'] ?? null),
            'state' => $this->nullIfEmpty($body['state'] ?? null),
        ];
    }

    private function nullIfEmpty($value): ?string
    {
        $value = trim((string)$value);
        return $value === '' ? null : $value;
    }

    private function formatCustomers(array $customers, int $studioId): array
    {
        $db = app()->db;
        $orders = $db->query(
            "SELECT customer_id, total_amount, amount_paid, status FROM orders WHERE studio_id = ?",
            [$studioId]
        )->fetchAll();

        $agg = [];
        foreach ($orders as $o) {
            if (DataFormatter::isOrderFinal((string)($o['status'] ?? ''))) {
                continue;
            }
            $cid = (int)$o['customer_id'];
            if (!isset($agg[$cid])) {
                $agg[$cid] = ['count' => 0, 'balance' => 0.0];
            }
            $agg[$cid]['count']++;
            $bal = (float)$o['total_amount'] - (float)$o['amount_paid'];
            if ($bal > 0.01) {
                $agg[$cid]['balance'] += $bal;
            }
        }

        $out = [];
        foreach ($customers as $i => $c) {
            $info = $agg[(int)$c['id']] ?? ['count' => 0, 'balance' => 0.0];
            $out[] = [
                'id' => $c['uuid'],
                'initials' => DataFormatter::initials((string)$c['name']),
                'name' => $c['name'],
                'phone' => $c['phone'] ?? null,
                'email' => $c['email'] ?? null,
                'address' => $c['address'] ?? null,
                'country' => $c['country'] ?? null,
                'state' => $c['state'] ?? null,
                'color' => DataFormatter::avatarColor($i),
                'order_count' => $info['count'],
                'balance' => round($info['balance'], 2),
                'is_archived' => (int)($c['is_archived'] ?? 0) === 1,
            ];
        }

        return $out;
    }
}
