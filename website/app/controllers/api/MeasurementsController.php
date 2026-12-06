<?php

namespace app\controllers\api;

use core\Request;

class MeasurementsController extends ApiController
{
    /** GET /api/measurement-templates — the seeded template definitions. */
    public function templates()
    {
        $this->requireAuth();
        $rows = app()->db->table('measurement_templates')->orderBy('id', 'ASC')->get();
        $out = [];
        foreach ($rows as $r) {
            $fields = json_decode((string)($r['fields'] ?? '[]'), true);
            $out[] = [
                'id' => $r['uuid'],
                'key' => $r['key_name'],
                'name' => $r['name'],
                'fields' => is_array($fields) ? $fields : [],
            ];
        }
        return $this->success(['templates' => $out]);
    }

    /** GET /api/customers/{uuid}/measurements — full history, newest first. */
    public function index($request, $uuid)
    {
        $user = $this->requireAuth();
        $customer = $this->customerFor($uuid, $this->studioId());
        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }

        $rows = app()->db->table('customer_measurements')
            ->where('customer_id', $customer['id'])
            ->orderBy('created_at', 'DESC')
            ->get();

        return $this->success(['measurements' => array_map([$this, 'serialize'], $rows)]);
    }

    /** POST /api/customers/{uuid}/measurements — create a measurement profile. */
    public function store(Request $request, $uuid)
    {
        $user = $this->requireAuth();
        $customer = $this->customerFor($uuid, $this->studioId());
        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }

        $body = $request->getBody();
        if (!is_array($body)) {
            $body = [];
        }

        $profileName = trim((string)($body['profile_name'] ?? ''));
        if ($profileName === '') {
            $profileName = 'New Profile';
        }
        $template = strtolower(trim((string)($body['template'] ?? 'custom')));
        $data = $this->collectMeasurements($body);

        app()->db->table('customer_measurements')->insert([
            'uuid' => $this->uuid(),
            'customer_id' => $customer['id'],
            'profile_name' => $profileName,
            'template' => $template,
            'measurements_data' => json_encode($data),
        ]);

        $created = app()->db->table('customer_measurements')
            ->where('customer_id', $customer['id'])
            ->orderBy('id', 'DESC')
            ->first();

        return $this->success(['measurement' => $this->serialize($created)], 'Measurement saved.', 201);
    }

    /** POST /api/customers/{uuid}/measurements/{m_uuid}/update. */
    public function update(Request $request, $uuid, $mUuid)
    {
        $user = $this->requireAuth();
        $customer = $this->customerFor($uuid, $this->studioId());
        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }
        $row = $this->measurementFor($mUuid, $customer['id']);
        if (!$row) {
            return $this->error('Measurement not found.', 404);
        }

        $body = $request->getBody();
        if (!is_array($body)) {
            $body = [];
        }

        $fields = [];
        if (isset($body['profile_name'])) {
            $fields['profile_name'] = trim((string)$body['profile_name']) !== '' ? trim((string)$body['profile_name']) : $row['profile_name'];
        }
        if (isset($body['template'])) {
            $fields['template'] = strtolower(trim((string)$body['template']));
        }
        if (isset($body['measurements']) || isset($body['custom_keys'])) {
            $fields['measurements_data'] = json_encode($this->collectMeasurements($body));
        }

        if (count($fields) > 0) {
            app()->db->table('customer_measurements')->where('id', $row['id'])->update($fields);
        }

        $updated = app()->db->table('customer_measurements')->find($row['id']);

        return $this->success(['measurement' => $this->serialize($updated)], 'Measurement updated.');
    }

    /** POST /api/customers/{uuid}/measurements/{m_uuid}/duplicate. */
    public function duplicate($request, $uuid, $mUuid)
    {
        $user = $this->requireAuth();
        $customer = $this->customerFor($uuid, $this->studioId());
        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }
        $row = $this->measurementFor($mUuid, $customer['id']);
        if (!$row) {
            return $this->error('Measurement not found.', 404);
        }

        app()->db->table('customer_measurements')->insert([
            'uuid' => $this->uuid(),
            'customer_id' => $customer['id'],
            'profile_name' => $row['profile_name'] . ' (copy)',
            'template' => $row['template'],
            'measurements_data' => $row['measurements_data'],
        ]);

        $created = app()->db->table('customer_measurements')
            ->where('customer_id', $customer['id'])
            ->orderBy('id', 'DESC')
            ->first();

        return $this->success(['measurement' => $this->serialize($created)], 'Measurement duplicated.');
    }

    /** DELETE /api/customers/{uuid}/measurements/{m_uuid}. */
    public function destroy($request, $uuid, $mUuid)
    {
        $user = $this->requireAuth();
        $customer = $this->customerFor($uuid, $this->studioId());
        if (!$customer) {
            return $this->error('Customer not found.', 404);
        }
        $row = $this->measurementFor($mUuid, $customer['id']);
        if (!$row) {
            return $this->error('Measurement not found.', 404);
        }

        app()->db->table('customer_measurements')->where('id', $row['id'])->delete();

        return $this->success([], 'Measurement deleted.');
    }

    private function customerFor(string $uuid, int $studioId): ?array
    {
        $customer = app()->db->table('customers')->where('uuid', $uuid)->where('studio_id', $studioId)->first();
        return $customer ?: null;
    }

    private function measurementFor(string $mUuid, int $customerId): ?array
    {
        $row = app()->db->table('customer_measurements')->where('uuid', $mUuid)->where('customer_id', $customerId)->first();
        return $row ?: null;
    }

    private function collectMeasurements(array $body): array
    {
        $data = [];
        if (isset($body['measurements']) && is_array($body['measurements'])) {
            foreach ($body['measurements'] as $key => $val) {
                if (is_array($val)) {
                    $value = trim((string)($val['value'] ?? ''));
                    if ($value !== '') {
                        $data[$key] = [
                            'value' => $value,
                            'unit' => trim((string)($val['unit'] ?? '')),
                        ];
                    }
                } else {
                    if (trim((string)$val) !== '') {
                        $data[$key] = ['value' => trim((string)$val), 'unit' => ''];
                    }
                }
            }
        }
        if (isset($body['custom_keys']) && is_array($body['custom_keys']) && isset($body['custom_values']) && is_array($body['custom_values'])) {
            $units = $body['custom_units'] ?? [];
            for ($i = 0; $i < count($body['custom_keys']); $i++) {
                $k = trim((string)($body['custom_keys'][$i] ?? ''));
                $v = trim((string)($body['custom_values'][$i] ?? ''));
                if ($k !== '' && $v !== '') {
                    $data[$k] = [
                        'value' => $v,
                        'unit' => trim((string)($units[$i] ?? '')),
                    ];
                }
            }
        }
        return $data;
    }

    private function serialize(array $row): array
    {
        $decoded = json_decode((string)($row['measurements_data'] ?? '{}'), true);
        return [
            'id' => $row['uuid'],
            'profile_name' => $row['profile_name'] ?? '',
            'template' => $row['template'] ?? 'custom',
            'measurements' => is_array($decoded) ? $decoded : [],
            'created_at' => $row['created_at'] ?? null,
            'updated_at' => $row['updated_at'] ?? null,
        ];
    }
}
