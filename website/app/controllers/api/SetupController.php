<?php

namespace app\controllers\api;

use core\Request;

class SetupController extends ApiController
{
    /** GET /api/setup — current setup state (for pre-filling the wizard). */
    public function index()
    {
        $user = $this->requireAuth();
        $studio = $this->studioFor($user);
        if ($studio === null) {
            return $this->success(['studio' => null, 'setup_completed' => false]);
        }
        $studio['business_type'] = $this->decodeList($studio['business_type']);
        return $this->success([
            'studio' => $studio,
            'setup_completed' => (bool)$studio['setup_completed'],
        ]);
    }

    /** POST /api/setup — save the wizard answers and mark setup complete. */
    public function store(Request $request)
    {
        $user = $this->requireAuth();
        $studio = $this->studioFor($user);
        if ($studio === null) {
            return $this->error('No studio linked to this account.', 422);
        }

        $body = $request->getBody();
        if (!is_array($body)) {
            $body = [];
        }

        $fields = [];
        foreach (['name', 'phone', 'whatsapp', 'email', 'address', 'country', 'state', 'currency', 'timezone', 'measurement_system', 'working_days', 'default_delivery_period', 'working_hours', 'reminder_schedule'] as $key) {
            if (array_key_exists($key, $body)) {
                $fields[$key] = trim((string)($body[$key] ?? ''));
            }
        }
        if (isset($body['business_type']) && is_array($body['business_type'])) {
            $fields['business_type'] = json_encode(array_values(array_filter($body['business_type'], 'is_string')));
        }

        $fields['setup_completed'] = 1;

        if (count($fields) === 0) {
            return $this->error('No setup data provided.', 422);
        }

        app()->db->table('studios')->where('id', (int)$studio['id'])->update($fields);

        $updated = app()->db->table('studios')->find((int)$studio['id']);
        $updated['business_type'] = $this->decodeList($updated['business_type']);

        return $this->success([
            'studio' => $updated,
            'setup_completed' => true,
        ], 'Your studio is set up.');
    }

    private function studioFor(array $user): ?array
    {
        $studio = app()->db->table('studios')->where('user_id', (int)$user['id'])->first();
        return $studio ?: null;
    }

    private function decodeList($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (!is_string($value) || $value === '') {
            return [];
        }
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }
}
