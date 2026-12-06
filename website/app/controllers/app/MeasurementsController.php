<?php
namespace app\controllers\app;

use core\Request;

class MeasurementsController extends AppBaseController
{
    public function store(Request $request, $customer_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customer = $db->table('customers')->where('uuid', $customer_uuid)->where('studio_id', $studio['id'])->first();
        if (!$customer) {
            redirect('/app/customers');
            return;
        }

        $body = $request->getBody();
        $profile_name = trim($body['profile_name'] ?? 'New Profile');
        $template = trim($body['template'] ?? 'custom');
        
        $measurements_data = [];
        if (isset($body['measurements']) && is_array($body['measurements'])) {
            foreach ($body['measurements'] as $key => $val) {
                if (trim($val) !== '') {
                    $measurements_data[$key] = trim($val);
                }
            }
        }
        
        // Handle custom fields (arrays of custom_keys and custom_values)
        if (isset($body['custom_keys']) && is_array($body['custom_keys']) && isset($body['custom_values']) && is_array($body['custom_values'])) {
            for ($i = 0; $i < count($body['custom_keys']); $i++) {
                $k = trim($body['custom_keys'][$i] ?? '');
                $v = trim($body['custom_values'][$i] ?? '');
                if ($k !== '' && $v !== '') {
                    $measurements_data[$k] = $v;
                }
            }
        }

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $db->table('customer_measurements')->insert([
            'uuid' => $uuid,
            'customer_id' => $customer['id'],
            'profile_name' => $profile_name,
            'template' => $template,
            'measurements_data' => json_encode($measurements_data)
        ]);

        session()->setFlash('success', 'Measurement profile saved successfully!');
        redirect('/app/customers/' . $customer_uuid);
    }

    public function update(Request $request, $customer_uuid, $measurement_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customer = $db->table('customers')->where('uuid', $customer_uuid)->where('studio_id', $studio['id'])->first();
        if (!$customer) {
            redirect('/app/customers');
            return;
        }

        $measurement = $db->table('customer_measurements')->where('uuid', $measurement_uuid)->where('customer_id', $customer['id'])->first();
        if (!$measurement) {
            redirect('/app/customers/' . $customer_uuid);
            return;
        }

        $body = $request->getBody();
        $profile_name = trim($body['profile_name'] ?? $measurement['profile_name']);
        
        $measurements_data = [];
        if (isset($body['measurements']) && is_array($body['measurements'])) {
            foreach ($body['measurements'] as $key => $val) {
                if (trim($val) !== '') {
                    $measurements_data[$key] = trim($val);
                }
            }
        }
        
        if (isset($body['custom_keys']) && is_array($body['custom_keys']) && isset($body['custom_values']) && is_array($body['custom_values'])) {
            for ($i = 0; $i < count($body['custom_keys']); $i++) {
                $k = trim($body['custom_keys'][$i] ?? '');
                $v = trim($body['custom_values'][$i] ?? '');
                if ($k !== '' && $v !== '') {
                    $measurements_data[$k] = $v;
                }
            }
        }

        $db->table('customer_measurements')->where('id', $measurement['id'])->update([
            'profile_name' => $profile_name,
            'measurements_data' => json_encode($measurements_data)
        ]);

        session()->setFlash('success', 'Measurement profile updated successfully!');
        redirect('/app/customers/' . $customer_uuid);
    }

    public function duplicate(Request $request, $customer_uuid, $measurement_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customer = $db->table('customers')->where('uuid', $customer_uuid)->where('studio_id', $studio['id'])->first();
        if (!$customer) {
            redirect('/app/customers');
            return;
        }

        $measurement = $db->table('customer_measurements')->where('uuid', $measurement_uuid)->where('customer_id', $customer['id'])->first();
        if (!$measurement) {
            redirect('/app/customers/' . $customer_uuid);
            return;
        }

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $db->table('customer_measurements')->insert([
            'uuid' => $uuid,
            'customer_id' => $customer['id'],
            'profile_name' => $measurement['profile_name'] . ' (Copy)',
            'template' => $measurement['template'],
            'measurements_data' => $measurement['measurements_data']
        ]);

        session()->setFlash('success', 'Measurement profile duplicated successfully!');
        redirect('/app/customers/' . $customer_uuid);
    }

    public function destroy(Request $request, $customer_uuid, $measurement_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customer = $db->table('customers')->where('uuid', $customer_uuid)->where('studio_id', $studio['id'])->first();
        if ($customer) {
            $measurement = $db->table('customer_measurements')->where('uuid', $measurement_uuid)->where('customer_id', $customer['id'])->first();
            if ($measurement) {
                // Delete using PDO
                $stmt = $db->pdo->prepare("DELETE FROM customer_measurements WHERE id = ?");
                $stmt->execute([$measurement['id']]);
                session()->setFlash('success', 'Measurement profile deleted.');
            }
        }

        redirect('/app/customers/' . $customer_uuid);
    }
}
