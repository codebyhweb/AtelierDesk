<?php
namespace app\controllers\app;

class DashboardController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];
        
        $currentMonthStart = date('Y-m-01 00:00:00');
        $lastMonthStart = date('Y-m-01 00:00:00', strtotime('-1 month'));
        $lastMonthEnd = date('Y-m-t 23:59:59', strtotime('-1 month'));
        
        $todayStr = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));

        // Revenue (Payments)
        $orders = $db->table('orders')->where('studio_id', $studioId)->get();
        $orderIds = array_column($orders, 'id');
        $payments = [];
        if (!empty($orderIds)) {
            $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
            $payments = $db->fetchAll("SELECT * FROM payments WHERE order_id IN ($placeholders) ORDER BY created_at DESC", $orderIds);
        }
        
        $revenueCurrentMonth = 0;
        $revenueLastMonth = 0;
        foreach ($payments as $p) {
            if ($p['created_at'] >= $currentMonthStart) {
                $revenueCurrentMonth += $p['amount'];
            } elseif ($p['created_at'] >= $lastMonthStart && $p['created_at'] <= $lastMonthEnd) {
                $revenueLastMonth += $p['amount'];
            }
        }
        $revenueGrowth = $revenueLastMonth > 0 ? (($revenueCurrentMonth - $revenueLastMonth) / $revenueLastMonth) * 100 : 0;

        // Core Order Metrics
        $todayOrdersCount = 0;
        $pendingDeliveriesCount = 0;
        $completedOrdersCount = 0;
        $ordersOverdue = 0;
        $outstandingBalance = 0;
        $todaySchedule = [];
        
        foreach ($orders as $o) {
            // Pending Deliveries
            if ($o['status'] !== 'completed' && $o['status'] !== 'delivered') {
                $pendingDeliveriesCount++;
            } else {
                $completedOrdersCount++;
            }
            
            // Today's Orders
            if ($o['due_date'] === $todayStr) {
                $todayOrdersCount++;
                $todaySchedule[] = $o;
            }
            
            // Overdue
            if ($o['due_date'] < $todayStr && $o['status'] !== 'completed' && $o['status'] !== 'delivered') {
                $ordersOverdue++;
            }
            
            // Outstanding Balance
            $balance = max(0, $o['total_amount'] - $o['amount_paid']);
            if ($balance > 0) {
                $outstandingBalance += $balance;
            }
        }

        // Customers
        $customers = $db->table('customers')->where('studio_id', $studioId)->get();
        $totalCustomersCount = count($customers);

        // Recent Orders Join
        $recentOrders = $db->fetchAll("
            SELECT o.*, c.name as customer_name 
            FROM orders o 
            LEFT JOIN customers c ON o.customer_id = c.id 
            WHERE o.studio_id = ? 
            ORDER BY o.created_at DESC 
            LIMIT 5
        ", [$studioId]);
        
        // Recent Payments Join
        $recentPayments = $db->fetchAll("
            SELECT p.*, o.description as order_desc, c.name as customer_name 
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            JOIN customers c ON o.customer_id = c.id
            WHERE o.studio_id = ?
            ORDER BY p.created_at DESC
            LIMIT 5
        ", [$studioId]);

        // Enrich todaySchedule with customer name
        foreach ($todaySchedule as &$ts) {
            foreach ($customers as $c) {
                if ($c['id'] == $ts['customer_id']) {
                    $ts['customer_name'] = $c['name'];
                    break;
                }
            }
        }

        return $this->render('app/dashboard', [
            'title' => 'Dashboard - AtelierDesk App',
            'studio' => $studio,
            'announcements' => $db->fetchAll("SELECT * FROM announcements WHERE status = 'active' ORDER BY created_at DESC LIMIT 3"),
            'metrics' => [
                'revenue_current' => $revenueCurrentMonth,
                'revenue_growth' => round($revenueGrowth),
                'today_orders' => $todayOrdersCount,
                'pending_deliveries' => $pendingDeliveriesCount,
                'completed_orders' => $completedOrdersCount,
                'total_customers' => $totalCustomersCount,
                'outstanding_balance' => $outstandingBalance,
                'orders_overdue' => $ordersOverdue
            ],
            'recentOrders' => $recentOrders,
            'recentPayments' => $recentPayments,
            'todaySchedule' => $todaySchedule
        ]);
    }
}
