<?php
namespace app\controllers\app;

use core\Request;

class CalendarController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        // Current view parameters
        $view = $_GET['view'] ?? 'week';
        $y = $_GET['y'] ?? date('Y');
        $m = $_GET['m'] ?? date('m');
        $w = $_GET['w'] ?? date('W');
        
        $staffFilter = $_GET['staff'] ?? '';

        $staffMembers = $db->fetchAll("SELECT DISTINCT assigned_staff FROM orders WHERE studio_id = ? AND assigned_staff IS NOT NULL AND assigned_staff != ''", [$studio['id']]);

        // Dates calculation
        $start = '';
        $end = '';
        
        if ($view === 'week') {
            $dto = new \DateTime();
            $dto->setISODate($y, $w);
            $start = $dto->format('Y-m-d');
            $dto->modify('+6 days');
            $end = $dto->format('Y-m-d');
            $monthName = $dto->format('F Y');
            
            $days = [];
            $curr = new \DateTime($start);
            for ($i = 0; $i < 7; $i++) {
                $days[] = [
                    'date' => $curr->format('Y-m-d'),
                    'day' => $curr->format('j'),
                    'is_current_month' => true,
                    'is_today' => $curr->format('Y-m-d') === date('Y-m-d')
                ];
                $curr->modify('+1 day');
            }
        } else {
            // Month view
            $firstDay = $y . '-' . sprintf('%02d', $m) . '-01';
            $monthName = date('F Y', strtotime($firstDay));
            $daysInMonth = date('t', strtotime($firstDay));
            
            $start = $firstDay;
            $end = $y . '-' . sprintf('%02d', $m) . '-' . $daysInMonth;
            
            $firstDayOfWeek = date('N', strtotime($firstDay)); // 1 (Mon) - 7 (Sun)
            
            $days = [];
            // Previous month padding
            if ($firstDayOfWeek > 1) {
                $prevMonth = date('Y-m', strtotime($firstDay . ' -1 month'));
                $prevMonthDays = date('t', strtotime($firstDay . ' -1 month'));
                for ($i = $firstDayOfWeek - 1; $i > 0; $i--) {
                    $dayNum = $prevMonthDays - $i + 1;
                    $days[] = [
                        'date' => $prevMonth . '-' . sprintf('%02d', $dayNum),
                        'day' => $dayNum,
                        'is_current_month' => false,
                        'is_today' => false
                    ];
                }
            }
            
            // Current month days
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $dateStr = $y . '-' . sprintf('%02d', $m) . '-' . sprintf('%02d', $i);
                $days[] = [
                    'date' => $dateStr,
                    'day' => $i,
                    'is_current_month' => true,
                    'is_today' => $dateStr === date('Y-m-d')
                ];
            }
            
            // Next month padding
            $remaining = count($days) % 7;
            if ($remaining > 0) {
                $nextMonth = date('Y-m', strtotime($firstDay . ' +1 month'));
                for ($i = 1; $i <= 7 - $remaining; $i++) {
                    $days[] = [
                        'date' => $nextMonth . '-' . sprintf('%02d', $i),
                        'day' => $i,
                        'is_current_month' => false,
                        'is_today' => false
                    ];
                }
            }
            
            $start = $days[0]['date'];
            $end = $days[count($days)-1]['date'];
        }

        // Fetch orders
        $sql = "SELECT o.*, c.name as customer_name 
                FROM orders o 
                JOIN customers c ON o.customer_id = c.id 
                WHERE o.studio_id = ? AND o.due_date >= ? AND o.due_date <= ?";
        $params = [$studio['id'], $start, $end];
        
        if ($staffFilter) {
            $sql .= " AND o.assigned_staff = ?";
            $params[] = $staffFilter;
        }
        
        $orders = $db->fetchAll($sql, $params);
        
        $eventsByDate = [];
        $deliveriesThisWeek = 0;
        $todayStr = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        
        foreach ($orders as $o) {
            if (!$o['due_date']) continue;
            
            if ($o['due_date'] >= $weekStart && $o['due_date'] <= $weekEnd) {
                $deliveriesThisWeek++;
            }
            
            $eventsByDate[$o['due_date']][] = $o;
        }

        return $this->render('app/calendar', [
            'title' => 'Calendar - AtelierDesk',
            'studio' => $studio,
            'staffMembers' => $staffMembers,
            'days' => $days,
            'eventsByDate' => $eventsByDate,
            'monthName' => $monthName,
            'deliveriesThisWeek' => $deliveriesThisWeek,
            'viewMode' => $view,
            'y' => $y,
            'm' => $m,
            'w' => $w,
            'staffFilter' => $staffFilter
        ]);
    }

    public function updateDate(\core\Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $uuid = $body['id'] ?? '';
        $newDate = $body['date'] ?? '';

        if ($uuid && $newDate) {
            $order = $db->table('orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
            if ($order) {
                $db->table('orders')->where('id', $order['id'])->update(['due_date' => $newDate]);
                $db->table('order_logs')->insert([
                    'order_id' => $order['id'],
                    'type' => 'note',
                    'message' => 'Delivery date updated to ' . date('d M Y', strtotime($newDate)) . ' via Calendar.'
                ]);
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }
        }
        
        http_response_code(400);
        echo json_encode(['success' => false]);
        exit;
    }
}
