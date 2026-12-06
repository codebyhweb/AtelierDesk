<?php
namespace app\controllers\app;

use core\Request;

class TasksController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $user = app()->user;
        $role = $user->role ?? 'owner';

        // Managers and Owners see all tasks. Standard staff only see their own.
        $params = [$studio['id']];
        $where = "t.studio_id = ?";
        if ($role !== 'owner' && $role !== 'manager') {
            $where .= " AND t.assigned_to = ?";
            $params[] = $user->id;
        }

        $tasks = $db->fetchAll("
            SELECT t.*, u.first_name, u.last_name, o.order_number 
            FROM tasks t 
            JOIN users u ON t.assigned_to = u.id 
            LEFT JOIN orders o ON t.order_id = o.id 
            WHERE $where 
            ORDER BY t.deadline ASC, t.created_at DESC
        ", $params);

        $pending = [];
        $in_progress = [];
        $completed = [];

        foreach ($tasks as $t) {
            if ($t['status'] === 'completed') $completed[] = $t;
            elseif ($t['status'] === 'in_progress') $in_progress[] = $t;
            else $pending[] = $t;
        }

        // Fetch staff members for task assignment dropdown
        $staff = $db->fetchAll("
            SELECT u.id, u.first_name, u.last_name, u.role FROM users u
            LEFT JOIN staff s ON s.user_id = u.id
            WHERE s.studio_id = ? OR u.id = ?
        ", [$studio['id'], $studio['user_id']]);
        
        // Fetch active orders for dropdown
        $orders = $db->fetchAll("SELECT id, order_number, garment_type FROM orders WHERE studio_id = ? AND status != 'completed' AND status != 'delivered'", [$studio['id']]);

        return $this->render('app/tasks', [
            'title' => 'Tasks - AtelierDesk',
            'studio' => $studio,
            'pending' => $pending,
            'in_progress' => $in_progress,
            'completed' => $completed,
            'staffList' => $staff,
            'activeOrders' => $orders,
            'userRole' => $role
        ]);
    }

    public function store(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $body = $request->getBody();

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $order_id = !empty($body['order_id']) ? $body['order_id'] : null;

        $db->table('tasks')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'order_id' => $order_id,
            'title' => $body['title'] ?? 'New Task',
            'assigned_to' => $body['assigned_to'] ?? app()->user->id,
            'deadline' => !empty($body['deadline']) ? $body['deadline'] : null,
            'status' => 'pending'
        ]);

        $this->notify('New Task', "A new task '{$body['title']}' has been assigned.", 'system');

        session()->setFlash('success', 'Task created successfully.');
        redirect('/app/tasks');
    }

    public function updateStatus(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $task = $db->table('tasks')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if ($task) {
            $body = $request->getBody();
            $status = $body['status'] ?? 'pending';
            
            if (in_array($status, ['pending', 'in_progress', 'completed'])) {
                $db->table('tasks')->where('id', $task['id'])->update(['status' => $status]);
            }
        }

        redirect('/app/tasks');
    }
}
