<?php
namespace app\controllers\app;

use core\Request;

class OrdersController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        
        $orders = $db->fetchAll("
            SELECT o.*, c.name as customer_name 
            FROM orders o 
            LEFT JOIN customers c ON o.customer_id = c.id 
            WHERE o.studio_id = ? 
            ORDER BY o.created_at DESC 
        ", [$studio['id']]);

        $activeCount = 0;
        $overdueCount = 0;
        $today = date('Y-m-d');
        $threeDays = date('Y-m-d', strtotime('+3 days'));
        $sevenDays = date('Y-m-d', strtotime('+7 days'));

        foreach ($orders as &$o) {
            $status = strtolower($o['status'] ?? 'draft');
            $isActive = !in_array($status, ['delivered', 'completed']);
            $isOverdue = false;

            if ($isActive && $o['due_date'] && $o['due_date'] < $today) {
                $isOverdue = true;
                $o['status'] = 'overdue'; // dynamically set for display
            }

            if ($isActive) {
                $activeCount++;
                if ($isOverdue) $overdueCount++;
            }

            // Calculate Dynamic Priority based on due date
            $priority = 'Low';
            $priorityColor = 'rgb(63, 140, 116)'; // Green
            if ($isOverdue || ($o['due_date'] && $o['due_date'] <= $threeDays)) {
                $priority = 'High';
                $priorityColor = 'rgb(192, 80, 63)'; // Red
            } elseif ($o['due_date'] && $o['due_date'] <= $sevenDays) {
                $priority = 'Medium';
                $priorityColor = 'rgb(201, 154, 63)'; // Yellow
            }
            
            $o['is_overdue'] = $isOverdue;
            $o['priority'] = $priority;
            $o['priority_color'] = $priorityColor;
        }

        return $this->render('app/orders', [
            'title' => 'Orders - AtelierDesk App',
            'studio' => $studio,
            'orders' => $orders,
            'activeCount' => $activeCount,
            'overdueCount' => $overdueCount
        ]);
    }

    public function create()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $customers = $db->fetchAll("SELECT id, uuid, name FROM customers WHERE studio_id = ? ORDER BY name ASC", [$studio['id']]);

        return $this->render('app/order_create', [
            'title' => 'New Order - AtelierDesk App',
            'studio' => $studio,
            'customers' => $customers
        ]);
    }

    public function store(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $customer_id = $body['customer_id'] ?? null;
        if (!$customer_id) {
            session()->setFlash('error', 'Please select a customer.');
            redirect('/app/orders/create');
            return;
        }

        $customer = $db->table('customers')->where('id', $customer_id)->where('studio_id', $studio['id'])->first();
        if (!$customer) {
            session()->setFlash('error', 'Invalid customer selected.');
            redirect('/app/orders/create');
            return;
        }

        // Generate Order Number
        $count = $db->table('orders')->where('studio_id', $studio['id'])->count();
        $order_number = 'ORD-' . date('Y') . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $garment_type = $body['garment_type'] ?? '';
        $quantity = (int)($body['quantity'] ?? 1);
        $priority = $body['priority'] ?? 'normal';
        $due_date = $body['due_date'] ?? null;
        if (empty($due_date)) $due_date = null;
        $assigned_staff = $body['assigned_staff'] ?? '';
        $estimated_price = (float)($body['estimated_price'] ?? 0);
        $deposit = (float)($body['deposit'] ?? 0);
        $special_instructions = $body['special_instructions'] ?? '';

        $db->table('orders')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'customer_id' => $customer['id'],
            'description' => $garment_type . ($quantity > 1 ? " (x$quantity)" : ''),
            'total_amount' => $estimated_price,
            'amount_paid' => $deposit,
            'status' => 'draft',
            'due_date' => $due_date,
            'order_number' => $order_number,
            'garment_type' => $garment_type,
            'quantity' => $quantity,
            'priority' => $priority,
            'assigned_staff' => $assigned_staff,
            'special_instructions' => $special_instructions
        ]);
        $orderId = (int)$db->lastInsertId();

        if ($deposit > 0) {
            $payment_uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
            $db->table('payments')->insert([
                'uuid' => $payment_uuid,
                'order_id' => $orderId,
                'amount' => $deposit,
                'payment_method' => 'cash' // Defaulting to cash for initial deposit
            ]);
        }

        // Handle File Uploads
        $uploadDir = \core\Application::$ROOT_DIR . '/storage/uploads/orders/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0700, true) && !is_dir($uploadDir)) {
            $uploadDir = '';
        }

        $allowedMimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
        ];
        $files = $_FILES['files'] ?? [];
        if ($uploadDir !== '' && !empty($files['name'][0]) && is_array($files['name'])) {
            $fileCount = min(count($files['name']), 10);
            for ($i = 0; $i < $fileCount; $i++) {
                $tmpPath = $files['tmp_name'][$i] ?? '';
                $extension = strtolower(pathinfo($files['name'][$i] ?? '', PATHINFO_EXTENSION));
                $size = (int)($files['size'][$i] ?? 0);

                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
                    || !isset($allowedMimeTypes[$extension])
                    || $size <= 0
                    || $size > 10 * 1024 * 1024
                    || !is_uploaded_file($tmpPath)) {
                    continue;
                }

                $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($tmpPath);
                if ($mimeType !== $allowedMimeTypes[$extension]) {
                    continue;
                }

                $filename = bin2hex(random_bytes(16)) . '.' . $extension;
                if (move_uploaded_file($tmpPath, $uploadDir . $filename)) {
                    $fileUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
                    $db->table('order_files')->insert([
                        'uuid' => $fileUuid,
                        'order_id' => $orderId,
                        'file_type' => 'reference',
                        'file_path' => $filename,
                    ]);
                }
            }
        }

        $db->table('order_logs')->insert([
            'order_id' => $orderId,
            'type' => 'status_change',
            'message' => 'Order created in Draft stage.'
        ]);

        $this->notify(
            'Order Created',
            "New {$garment_type} order ({$order_number}) created for this studio.",
            'order'
        );

        session()->setFlash('success', 'Order created successfully! Order No: ' . $order_number);
        redirect('/app/orders/' . $uuid);
    }

    public function show(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            redirect('/app/orders');
            return;
        }

        $today = date('Y-m-d');
        $status = strtolower($order['status'] ?? 'draft');
        $isActive = !in_array($status, ['delivered', 'completed']);
        $isOverdue = false;

        if ($isActive && $order['due_date'] && $order['due_date'] < $today) {
            $isOverdue = true;
            $order['status'] = 'overdue';
            
            // Check if overdue reminder was sent today
            $reminders = $db->fetchAll("SELECT * FROM order_logs WHERE order_id = ? AND type = 'system_reminder' AND DATE(created_at) = ?", [$order['id'], $today]);
            if (empty($reminders)) {
                $db->table('order_logs')->insert([
                    'order_id' => $order['id'],
                    'type' => 'system_reminder',
                    'message' => 'System Reminder: Order is currently overdue.'
                ]);
            }
        }

        $customer = $db->table('customers')->where('id', $order['customer_id'])->first();
        $files = $db->fetchAll("SELECT * FROM order_files WHERE order_id = ?", [$order['id']]);
        foreach ($files as &$file) {
            $file['secure_url'] = '/app/orders/files/' . rawurlencode($file['uuid']);
        }
        unset($file);
        $logs = $db->fetchAll("SELECT * FROM order_logs WHERE order_id = ? ORDER BY created_at DESC", [$order['id']]);
        $payments = $db->fetchAll("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC", [$order['id']]);

        // Generate QR code data using Google Charts API
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($order['order_number'] ?: str_pad($order['id'], 4, '0', STR_PAD_LEFT));
        // Simple Barcode generating API
        $barcodeUrl = 'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($order['order_number'] ?: str_pad($order['id'], 4, '0', STR_PAD_LEFT)) . '&code=Code128&translate-esc=true';

        return $this->render('app/order_detail', [
            'title' => 'Order ' . ($order['order_number'] ?: '#' . $order['id']) . ' - AtelierDesk',
            'studio' => $studio,
            'order' => $order,
            'customer' => $customer,
            'files' => $files,
            'logs' => $logs,
            'payments' => $payments,
            'qrCodeUrl' => $qrCodeUrl,
            'barcodeUrl' => $barcodeUrl
        ]);
    }

    public function file(Request $request, $fileUuid): void
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $matches = app()->db->fetchAll(
            'SELECT f.file_path FROM order_files f JOIN orders o ON o.id = f.order_id WHERE f.uuid = ? AND o.studio_id = ? LIMIT 1',
            [$fileUuid, (int)$studio['id']]
        );
        $file = $matches[0] ?? null;

        if (!$file) {
            http_response_code(404);
            exit;
        }

        $this->streamPrivateUpload((string)$file['file_path'], 'orders');
    }

    public function updateStatus(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            redirect('/app/orders');
            return;
        }

        $body = $request->getBody();
        $new_status = $body['status'] ?? '';
        $valid_stages = ['draft', 'measurements taken', 'fabric received', 'cutting', 'sewing', 'first fitting', 'alterations', 'quality check', 'ready for pickup', 'delivered', 'completed'];
        
        if (in_array(strtolower($new_status), $valid_stages)) {
            $db->table('orders')->where('id', $order['id'])->update(['status' => $new_status]);
            
            $db->table('order_logs')->insert([
                'order_id' => $order['id'],
                'type' => 'status_change',
                'message' => 'Stage updated to: ' . ucwords($new_status)
            ]);
            
            session()->setFlash('success', 'Order stage updated to ' . ucwords($new_status));
        }

        redirect('/app/orders/' . $uuid);
    }

    public function applyDiscount(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            redirect('/app/orders');
            return;
        }

        $body = $request->getBody();
        $discount = (float)($body['discount'] ?? 0);
        
        // Ensure discount is not greater than total amount
        if ($discount > $order['total_amount']) {
            $discount = $order['total_amount'];
        }

        $db->table('orders')->where('id', $order['id'])->update(['discount' => $discount]);

        $db->table('order_logs')->insert([
            'order_id' => $order['id'],
            'type' => 'note',
            'message' => 'Discount updated to ₦' . number_format($discount)
        ]);

        session()->setFlash('success', 'Discount applied successfully.');
        redirect('/app/orders/' . $uuid);
    }
}
