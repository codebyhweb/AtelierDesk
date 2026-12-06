<?php

namespace app\controllers\app;

use core\Request;

class ReportsController extends AppBaseController
{
    public function index(Request $request)
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];

        // Dynamic Calculations
        $totalSales = (float)($db->fetchAll("
            SELECT SUM(p.amount) as total 
            FROM payments p 
            JOIN orders o ON p.order_id = o.id 
            WHERE o.studio_id = ?
        ", [$studioId])[0]['total'] ?? 0);

        $totalExpenses = (float)($db->fetchAll("
            SELECT SUM(amount) as total 
            FROM expenses 
            WHERE studio_id = ?
        ", [$studioId])[0]['total'] ?? 0);

        // Top Customers by spend
        $bestCustRows = $db->fetchAll("
            SELECT c.name, SUM(p.amount) as spent
            FROM customers c
            JOIN orders o ON o.customer_id = c.id
            JOIN payments p ON p.order_id = o.id
            WHERE o.studio_id = ?
            GROUP BY c.id, c.name
            ORDER BY spent DESC
            LIMIT 5
        ", [$studioId]);

        $bestCustomers = [];
        $colors = ['bg-iris-light text-iris', 'bg-terracotta/20 text-terracotta', 'bg-slate/20 text-slate', 'bg-emerald-100 text-emerald-700'];
        $idx = 0;
        foreach ($bestCustRows as $bc) {
            $parts = explode(' ', trim($bc['name']));
            $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
            $bestCustomers[] = [
                'initials' => $initials ?: 'CU',
                'color' => $colors[$idx % count($colors)],
                'name' => $bc['name'],
                'spent' => (float)$bc['spent']
            ];
            $idx++;
        }

        // Fallback for empty state or new studios
        if (empty($bestCustomers)) {
            $bestCustomers = [
                ['initials' => 'CU', 'color' => 'bg-iris-light text-iris', 'name' => 'No customer payments yet', 'spent' => 0]
            ];
        }

        // Popular Items
        $popularRows = $db->fetchAll("
            SELECT garment_type as name, COUNT(*) as orders
            FROM orders
            WHERE studio_id = ? AND garment_type IS NOT NULL AND garment_type != ''
            GROUP BY garment_type
            ORDER BY orders DESC
            LIMIT 5
        ", [$studioId]);

        $popularItems = !empty($popularRows) ? $popularRows : [
            ['name' => 'General Garments', 'orders' => 0]
        ];

        // Monthly sales trend (last 7 months)
        $monthlySales = [];
        $currentMonth = (int)date('n');
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        for ($i = 6; $i >= 0; $i--) {
            $mIdx = ($currentMonth - $i - 1 + 12) % 12;
            $mNum = $mIdx + 1;
            $mName = $monthNames[$mIdx];
            $val = (float)($db->fetchAll("
                SELECT SUM(p.amount) as total
                FROM payments p
                JOIN orders o ON p.order_id = o.id
                WHERE o.studio_id = ? AND MONTH(p.created_at) = ?
            ", [$studioId, $mNum])[0]['total'] ?? 0);
            
            $monthlySales[] = [
                'month' => $mName,
                'value' => $val > 0 ? $val : 0,
                'highlight' => ($i === 0)
            ];
        }

        $reportsData = [
            'total_sales' => $totalSales,
            'sales_growth' => 0.0,
            'expenses' => $totalExpenses,
            'expense_growth' => 0.0,
            'monthly_sales' => $monthlySales,
            'best_customers' => $bestCustomers,
            'popular_items' => $popularItems,
            'ai_insight' => $totalSales > 0 ? "Your current net profit is " . number_format($totalSales - $totalExpenses) . ". Top category: {$popularItems[0]['name']}." : "Record client orders and payments to generate live studio financial analytics."
        ];

        return $this->render('app/reports', [
            'layout' => 'app',
            'title' => 'Reports - AtelierDesk',
            'studio' => $studio,
            'user' => app()->user,
            'reportsData' => $reportsData
        ]);
    }

    public function export(Request $request)
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $studio = $this->getStudioData();
        $db = app()->db;
        $studioId = $studio['id'];

        $orders = $db->fetchAll("
            SELECT o.order_number, c.name as customer_name, o.garment_type, o.status, o.total_amount, o.amount_paid, o.due_date, o.created_at
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            WHERE o.studio_id = ?
            ORDER BY o.created_at DESC
        ", [$studioId]);

        $filename = "atelierdesk_orders_" . date('Y-m-d') . ".csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Order Number', 'Customer Name', 'Garment Type', 'Status', 'Total Amount', 'Amount Paid', 'Due Date', 'Created At']);

        foreach ($orders as $o) {
            fputcsv($output, [
                $o['order_number'] ?? '',
                $o['customer_name'] ?? 'Guest',
                $o['garment_type'] ?? 'Custom',
                ucfirst($o['status'] ?? 'draft'),
                number_format((float)($o['total_amount'] ?? 0), 2),
                number_format((float)($o['amount_paid'] ?? 0), 2),
                $o['due_date'] ?? 'N/A',
                $o['created_at'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }
}
