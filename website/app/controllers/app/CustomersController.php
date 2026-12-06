<?php
namespace app\controllers\app;

class CustomersController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];
        
        $search = trim($_GET['search'] ?? '');
        $showArchived = isset($_GET['archived']) && $_GET['archived'] === '1';
        
        $query = "SELECT * FROM customers WHERE studio_id = ?";
        $params = [$studioId];
        
        if (!$showArchived) {
            $query .= " AND is_archived = 0";
        } else {
            $query .= " AND is_archived = 1";
        }
        
        if ($search !== '') {
            $query .= " AND (name LIKE ? OR phone LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        $query .= " ORDER BY created_at DESC";
        $customers = $db->fetchAll($query, $params);
        
        $orders = $db->table('orders')->where('studio_id', $studioId)->get();
        
        $customerStats = [];
        foreach ($customers as $c) {
            $customerStats[$c['id']] = ['order_count' => 0, 'balance' => 0];
        }
        
        foreach ($orders as $o) {
            $cid = $o['customer_id'];
            if (isset($customerStats[$cid])) {
                $customerStats[$cid]['order_count']++;
                $bal = max(0, $o['total_amount'] - $o['amount_paid']);
                $customerStats[$cid]['balance'] += $bal;
            }
        }
        
        foreach ($customers as &$c) {
            $c['order_count'] = $customerStats[$c['id']]['order_count'] ?? 0;
            $c['balance'] = $customerStats[$c['id']]['balance'] ?? 0;
            
            $parts = explode(' ', trim($c['name']));
            $initials = strtoupper(substr($parts[0], 0, 1));
            if (count($parts) > 1) {
                $initials .= strtoupper(substr($parts[count($parts)-1], 0, 1));
            }
            $c['initials'] = $initials;
            
            $colors = ['bg-iris', 'bg-terracotta', 'bg-emerald-600', 'bg-slate-500', 'bg-amber-600', 'bg-blue-600'];
            $c['color_class'] = $colors[$c['id'] % count($colors)];
        }

        return $this->render('app/customers', [
            'title' => 'Customers - AtelierDesk App',
            'studio' => $studio,
            'customers' => $customers,
            'countries' => $db->table('countries')->orderBy('name', 'ASC')->get(),
            'states' => $db->table('states')->orderBy('name', 'ASC')->get()
        ]);
    }

    public function create()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customers = $db->fetchAll("SELECT * FROM customers WHERE studio_id = ? AND is_archived = 0 ORDER BY created_at DESC", [$studio['id']]);

        return $this->render('app/customers', [
            'title' => 'New Customer - AtelierDesk App',
            'studio' => $studio,
            'customers' => $customers,
            'countries' => $db->table('countries')->orderBy('name', 'ASC')->get(),
            'states' => $db->table('states')->orderBy('name', 'ASC')->get(),
            'autoOpenModal' => true
        ]);
    }

    public function show($request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];

        $customer = $db->table('customers')->where('uuid', $uuid)->where('studio_id', $studioId)->first();
        
        if (!$customer) {
            redirect('/app/customers');
            return;
        }

        // Generate initials & color for header
        $parts = explode(' ', trim($customer['name']));
        $initials = strtoupper(substr($parts[0], 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(substr($parts[count($parts)-1], 0, 1));
        }
        $customer['initials'] = $initials;
        
        $colors = ['bg-iris', 'bg-terracotta', 'bg-emerald-600', 'bg-slate-500', 'bg-amber-600', 'bg-blue-600'];
        $customer['color_class'] = $colors[$customer['id'] % count($colors)];

        $activeOrders = $db->fetchAll("
            SELECT * FROM orders 
            WHERE customer_id = ? 
            ORDER BY created_at DESC
        ", [$customer['id']]);
        
        $customer['measurements_data'] = [];
        if (!empty($customer['measurements'])) {
            $customer['measurements_data'] = json_decode($customer['measurements'], true) ?: [];
        }

        // Fetch new measurements records
        $measurementsList = $db->fetchAll("
            SELECT * FROM customer_measurements 
            WHERE customer_id = ? 
            ORDER BY created_at DESC
        ", [$customer['id']]);
        
        // Decode JSON data for templates
        foreach ($measurementsList as &$m) {
            $m['data'] = json_decode($m['measurements_data'], true) ?: [];
        }
        
        $customer['payments'] = $db->fetchAll("
            SELECT p.*, o.description as order_description 
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            WHERE o.customer_id = ?
            ORDER BY p.created_at DESC
        ", [$customer['id']]);

        // Calculate balance
        $customer['balance'] = 0;
        foreach ($activeOrders as $o) {
            $bal = max(0, $o['total_amount'] - $o['amount_paid']);
            $customer['balance'] += $bal;
        }

        return $this->render('app/customer_detail', [
            'title' => $customer['name'] . ' - AtelierDesk App',
            'studio' => $studio,
            'activeCustomer' => $customer,
            'activeOrders' => $activeOrders,
            'measurementsList' => $measurementsList,
            'countries' => $db->table('countries')->orderBy('name', 'ASC')->get(),
            'states' => $db->table('states')->orderBy('name', 'ASC')->get()
        ]);
    }

    public function store()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $body = app()->request->getBody();
        
        $name = trim($body['name'] ?? '');
        if (!$name) {
            redirect('/app/customers');
            return;
        }
        
        $phone = trim($body['phone'] ?? '');
        $email = trim($body['email'] ?? '');
        $address = trim($body['address'] ?? '');
        $country = trim($body['country'] ?? '');
        $state = trim($body['state'] ?? '');
        
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
        
        app()->db->table('customers')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'country' => $country,
            'state' => $state,
            'is_archived' => 0,
            'measurements' => '{}'
        ]);
        
        $this->notify(
            'New Customer',
            "Customer {$name} has been added to your database.",
            'customer'
        );
        
        session()->setFlash('success', 'Customer added successfully!');
        redirect('/app/customers/' . $uuid);
    }

    public function update($request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $customer = app()->db->table('customers')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$customer) {
            redirect('/app/customers');
            return;
        }

        $body = app()->request->getBody();
        $name = trim($body['name'] ?? '');
        if (!$name) {
            redirect('/app/customers/' . $uuid);
            return;
        }

        app()->db->table('customers')->where('id', $customer['id'])->update([
            'name' => $name,
            'phone' => trim($body['phone'] ?? ''),
            'email' => trim($body['email'] ?? ''),
            'address' => trim($body['address'] ?? ''),
            'country' => trim($body['country'] ?? ''),
            'state' => trim($body['state'] ?? '')
        ]);

        session()->setFlash('success', 'Customer updated successfully!');
        redirect('/app/customers/' . $uuid);
    }

    public function destroy($request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $customer = app()->db->table('customers')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        
        if ($customer) {
            app()->db->table('customers')->where('id', $customer['id'])->update(['is_archived' => 1]);
            session()->setFlash('success', 'Customer deleted successfully.');
        }

        redirect('/app/customers');
    }
}
