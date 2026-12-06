<?php
namespace app\controllers\home;

use core\Controller;
use core\Request;

class TrackingController extends Controller
{
    public function show(Request $request, $uuid = null)
    {
        $db = app()->db;

        // If UUID is not in route params, check query param or POST body
        if (!$uuid) {
            $uuid = $_GET['code'] ?? $_GET['uuid'] ?? null;
        }

        $order = null;
        if ($uuid) {
            $uuid = trim($uuid);
            $order = $db->table('orders')->where('uuid', $uuid)->first();
            if (!$order) {
                // Try searching by order_number (e.g. ORD-2026-0001)
                $order = $db->table('orders')->where('order_number', $uuid)->first();
            }
        }

        if (!$order) {
            // Render lookup screen
            return $this->render('home/tracking_search', [
                'title' => 'Track Your Order - AtelierDesk',
                'searchedCode' => $uuid,
                'notFound' => !empty($uuid)
            ]);
        }

        $customer = $db->table('customers')->where('id', $order['customer_id'])->first();
        $studio = $db->table('studios')->where('id', $order['studio_id'])->first();

        // Get timeline (logs)
        $logs = $db->table('order_logs')->where('order_id', $order['id'])->orderBy('created_at', 'ASC')->get();
        
        // Get payments
        $payments = $db->table('payments')->where('order_id', $order['id'])->orderBy('created_at', 'ASC')->get();

        // Get messages
        $messages = $db->table('order_messages')->where('order_id', $order['id'])->orderBy('created_at', 'ASC')->get();

        return $this->render('home/tracking', [
            'title' => 'Track Order - ' . ($studio['name'] ?? 'AtelierDesk'),
            'order' => $order,
            'customer' => $customer,
            'studio' => $studio ?: ['name' => 'Fashion Studio'],
            'logs' => $logs,
            'payments' => $payments,
            'messages' => $messages
        ]);
    }

    public function sendMessage(Request $request, $uuid = null)
    {
        $db = app()->db;
        $body = $request->getBody();

        if (!$uuid) {
            $uuid = $body['order_uuid'] ?? null;
        }

        $order = $db->table('orders')->where('uuid', $uuid)->first();
        if (!$order) {
            $order = $db->table('orders')->where('order_number', $uuid)->first();
        }

        if (!$order) {
            redirect('/track');
            return;
        }

        $message = trim($body['message'] ?? '');

        if ($message) {
            $db->table('order_messages')->insert([
                'uuid' => sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)),
                'order_id' => $order['id'],
                'sender_type' => 'customer',
                'message' => $message
            ]);
        }

        redirect('/track/' . $order['uuid']);
    }
}
