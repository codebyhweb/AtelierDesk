<?php
namespace app\controllers\app;

use core\Request;

class PaymentsController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $this->requirePermission('payments');
        
        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];
        
        $currentMonthStart = date('Y-m-01 00:00:00');
        
        // Orders
        $orders = $db->table('orders')->where('studio_id', $studioId)->get();
        $orderIds = array_column($orders, 'id');
        
        $payments = [];
        if (!empty($orderIds)) {
            $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
            $payments = $db->fetchAll("SELECT * FROM payments WHERE order_id IN ($placeholders) ORDER BY created_at DESC", $orderIds);
        }
        
        $collectedThisMonth = 0;
        foreach ($payments as $p) {
            if ($p['created_at'] >= $currentMonthStart) {
                $collectedThisMonth += $p['amount'];
            }
        }
        
        $outstandingBalance = 0;
        $depositsHeld = 0;
        $outstandingOrders = [];
        
        foreach ($orders as $o) {
            $balance = max(0, $o['total_amount'] - $o['amount_paid']);
            if ($balance > 0) {
                $outstandingBalance += $balance;
                
                // Fetch customer details to add to order
                $customer = $db->table('customers')->where('id', $o['customer_id'])->first();
                $o['customer_name'] = $customer['name'] ?? 'Unknown';
                
                $outstandingOrders[] = $o;
            }
            if ($o['status'] !== 'completed' && $o['status'] !== 'delivered' && $o['amount_paid'] > 0) {
                $depositsHeld += $o['amount_paid'];
            }
        }
        
        // Recent Payments Join
        $recentTransactions = $db->fetchAll("
            SELECT p.*, o.description as order_desc, c.name as customer_name 
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            JOIN customers c ON o.customer_id = c.id
            WHERE o.studio_id = ?
            ORDER BY p.created_at DESC
            LIMIT 15
        ", [$studioId]);
        
        // Sort outstanding orders by due date (oldest due date first)
        usort($outstandingOrders, function($a, $b) {
            return strtotime($a['due_date']) - strtotime($b['due_date']);
        });

        return $this->render('app/payments/index', [
            'title' => 'Payments - AtelierDesk',
            'collectedThisMonth' => $collectedThisMonth,
            'outstandingBalance' => $outstandingBalance,
            'depositsHeld' => $depositsHeld,
            'recentTransactions' => $recentTransactions,
            'outstandingOrders' => array_slice($outstandingOrders, 0, 10), // Limit to 10
        ]);
    }

    public function store(Request $request, $uuid)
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
        $amount = (float)($body['amount'] ?? 0);
        $method = $body['payment_method'] ?? 'cash';
        $ref = $body['reference_number'] ?? '';
        $notes = $body['notes'] ?? '';

        if ($amount > 0) {
            $payment_uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
            
            $db->table('payments')->insert([
                'uuid' => $payment_uuid,
                'order_id' => $order['id'],
                'amount' => $amount,
                'payment_method' => $method,
                'reference_number' => $ref,
                'notes' => $notes
            ]);

            // Update order amount_paid
            $newPaid = $order['amount_paid'] + $amount;
            $db->table('orders')->where('id', $order['id'])->update(['amount_paid' => $newPaid]);

            // Log activity
            $db->table('order_logs')->insert([
                'order_id' => $order['id'],
                'type' => 'payment',
                'message' => "Payment of ₦" . number_format($amount) . " received via " . ucwords($method)
            ]);

            // Notifications
            $this->notify(
                'Payment Received',
                "₦" . number_format($amount) . " received for order " . ($order['order_number'] ?: '#' . $order['id']),
                'payment'
            );

            // Calculate balance for potential "balance due" notification
            $total = (float)$order['total_amount'];
            $discount = (float)$order['discount'];
            $balance = max(0, $total - $discount - $newPaid);
            if ($balance > 0) {
                $this->notify(
                    'Balance Due',
                    "Outstanding balance of ₦" . number_format($balance) . " remains on order " . ($order['order_number'] ?: '#' . $order['id']),
                    'payment'
                );
            }

            session()->setFlash('success', 'Payment recorded successfully.');
        }

        redirect('/app/orders/' . $uuid);
    }

    public function receipt(Request $request, $order_uuid, $payment_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('orders')->where('uuid', $order_uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            redirect('/app/orders');
            return;
        }

        $payment = $db->table('payments')->where('uuid', $payment_uuid)->where('order_id', $order['id'])->first();
        if (!$payment) {
            redirect('/app/orders/' . $order_uuid);
            return;
        }

        $customer = $db->table('customers')->where('id', $order['customer_id'])->first();

        return $this->render('app/payment_receipt', [
            'title' => 'Receipt - AtelierDesk',
            'studio' => $studio,
            'order' => $order,
            'payment' => $payment,
            'customer' => $customer
        ]);
    }
}
