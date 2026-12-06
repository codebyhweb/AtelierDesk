<?php
namespace app\controllers\app;

use core\Request;

class InventoryController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $inventory = $db->fetchAll("SELECT * FROM inventory WHERE studio_id = ? ORDER BY category ASC, name ASC", [$studio['id']]);

        // Group by category for easier display
        $grouped = [];
        $lowStockCount = 0;
        foreach ($inventory as $item) {
            $cat = $item['category'];
            if (!isset($grouped[$cat])) $grouped[$cat] = [];
            $grouped[$cat][] = $item;

            if ($item['quantity'] <= $item['minimum_stock']) {
                $lowStockCount++;
            }
        }

        return $this->render('app/inventory', [
            'title' => 'Inventory - AtelierDesk',
            'studio' => $studio,
            'groupedInventory' => $grouped,
            'lowStockCount' => $lowStockCount
        ]);
    }

    public function show(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $item = $db->table('inventory')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        
        if (!$item) {
            session()->setFlash('error', 'Inventory item not found.');
            redirect('/app/inventory');
            return;
        }

        // Mock recent usage for display based on the UI requested
        $usage = [
            ['type' => 'order', 'desc' => 'Order #0428 · Chidinma A.', 'change' => '−3 ' . $item['unit'], 'color' => 'text-[#C0503F]'],
            ['type' => 'order', 'desc' => 'Order #0422 · Bisi O.', 'change' => '−6 ' . $item['unit'], 'color' => 'text-[#C0503F]'],
            ['type' => 'restock', 'desc' => 'Restock · ' . ($item['supplier'] ?: 'Supplier'), 'change' => '+40 ' . $item['unit'], 'color' => 'text-[#3F8C74]']
        ];

        return $this->render('app/inventory_detail', [
            'title' => $item['name'] . ' - AtelierDesk',
            'studio' => $studio,
            'item' => $item,
            'usage' => $usage
        ]);
    }

    public function store(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $db->table('inventory')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'category' => $body['category'] ?? 'Other',
            'name' => $body['name'] ?? '',
            'quantity' => (float)($body['quantity'] ?? 0),
            'unit' => $body['unit'] ?? 'pcs',
            'supplier' => $body['supplier'] ?? '',
            'purchase_price' => (float)($body['purchase_price'] ?? 0),
            'selling_price' => (float)($body['selling_price'] ?? 0),
            'minimum_stock' => (float)($body['minimum_stock'] ?? 0),
            'expiry_date' => !empty($body['expiry_date']) ? $body['expiry_date'] : null
        ]);

        session()->setFlash('success', 'Inventory item added successfully.');
        redirect('/app/inventory');
    }

    public function update(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $item = $db->table('inventory')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if ($item) {
            $body = $request->getBody();
            $newQuantity = (float)($body['quantity'] ?? $item['quantity']);
            $minStock = (float)($body['minimum_stock'] ?? $item['minimum_stock']);

            $db->table('inventory')->where('id', $item['id'])->update([
                'category' => $body['category'] ?? $item['category'],
                'name' => $body['name'] ?? $item['name'],
                'quantity' => $newQuantity,
                'unit' => $body['unit'] ?? $item['unit'],
                'supplier' => $body['supplier'] ?? $item['supplier'],
                'purchase_price' => (float)($body['purchase_price'] ?? $item['purchase_price']),
                'selling_price' => (float)($body['selling_price'] ?? $item['selling_price']),
                'minimum_stock' => $minStock,
                'expiry_date' => !empty($body['expiry_date']) ? $body['expiry_date'] : $item['expiry_date']
            ]);

            // Low Stock Notification Trigger
            if ($newQuantity <= $minStock && $item['quantity'] > $item['minimum_stock']) {
                $this->notify(
                    'Low Stock Alert', 
                    "Inventory for {$item['name']} has dropped to {$newQuantity} {$item['unit']} (Minimum: {$minStock}).", 
                    'inventory'
                );
            }

            session()->setFlash('success', 'Item updated successfully.');
        }

        redirect('/app/inventory');
    }

    public function delete(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $db->table('inventory')->where('uuid', $uuid)->where('studio_id', $studio['id'])->delete();
        session()->setFlash('success', 'Item deleted successfully.');
        redirect('/app/inventory');
    }
}
