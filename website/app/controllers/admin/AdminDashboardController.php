<?php
namespace app\controllers\admin;

use core\Controller;
use core\Request;
use core\Application;

class AdminDashboardController extends Controller
{
    public string $layout = 'admin';

    private function requireSuperAdmin()
    {
        if (!session()->get('admin_id')) {
            session()->setFlash('error', 'Unauthorized access.');
            redirect('/manage/login');
            exit;
        }
    }

    public function index()
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        // Platform Analytics
        $totalStudios = $db->fetchAll("SELECT COUNT(*) as c FROM studios")[0]['c'] ?? 0;
        $totalOrders = $db->fetchAll("SELECT COUNT(*) as c FROM orders")[0]['c'] ?? 0;
        $mrr = $db->fetchAll("SELECT SUM(p.price) as mrr FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.status = 'active'")[0]['mrr'] ?? 0;
        
        $recentStudios = $db->fetchAll("SELECT s.*, u.first_name, u.last_name, u.email FROM studios s JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC LIMIT 5");

        return $this->render('admin/dashboard', [
            'title' => 'Dashboard - SuperAdmin',
            'stats' => [
                'studios' => $totalStudios,
                'orders' => $totalOrders,
                'mrr' => $mrr
            ],
            'recentStudios' => $recentStudios
        ]);
    }

    public function businesses()
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        $studios = $db->fetchAll("
            SELECT s.*, u.first_name, u.last_name, u.email, p.name as plan_name 
            FROM studios s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN subscriptions sub ON s.id = sub.studio_id 
            LEFT JOIN plans p ON sub.plan_id = p.id 
            ORDER BY s.created_at DESC
        ");

        return $this->render('admin/businesses', [
            'title' => 'Businesses - SuperAdmin',
            'studios' => $studios
        ]);
    }

    public function updateStudioStatus(Request $request)
    {
        $this->requireSuperAdmin();
        $db = app()->db;
        $body = $request->getBody();
        
        if (isset($body['studio_id']) && isset($body['status'])) {
            $db->pdo->exec("UPDATE studios SET status = ".$db->pdo->quote($body['status'])." WHERE id = ".intval($body['studio_id']));
            session()->setFlash('success', 'Studio status updated.');
        }
        
        redirect('/manage/businesses');
        exit;
    }

    public function support()
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        $tickets = $db->fetchAll("
            SELECT t.*, s.name as studio_name 
            FROM support_tickets t 
            JOIN studios s ON t.studio_id = s.id 
            ORDER BY t.created_at DESC
        ");

        return $this->render('admin/support', [
            'title' => 'Support Tickets - SuperAdmin',
            'tickets' => $tickets
        ]);
    }

    public function closeTicket(Request $request)
    {
        $this->requireSuperAdmin();
        $db = app()->db;
        $body = $request->getBody();
        
        if (isset($body['ticket_id'])) {
            $db->pdo->exec("UPDATE support_tickets SET status = 'closed' WHERE id = ".intval($body['ticket_id']));
        }
        redirect('/manage/support');
        exit;
    }

    public function announcements()
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        $announcements = $db->fetchAll("SELECT * FROM announcements ORDER BY created_at DESC");

        return $this->render('admin/announcements', [
            'title' => 'Announcements - SuperAdmin',
            'announcements' => $announcements
        ]);
    }

    public function createAnnouncement(Request $request)
    {
        $this->requireSuperAdmin();
        $db = app()->db;
        $body = $request->getBody();

        if (!empty($body['title']) && !empty($body['content'])) {
            $db->table('announcements')->insert([
                'title' => $body['title'],
                'content' => $body['content'],
                'status' => 'active'
            ]);
            session()->setFlash('success', 'Announcement published.');
        }

        redirect('/manage/announcements');
        exit;
    }

    public function audit()
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        $logs = $db->fetchAll("
            SELECT a.*, s.name as studio_name, u.first_name, u.last_name 
            FROM activity_logs a 
            LEFT JOIN studios s ON a.studio_id = s.id 
            LEFT JOIN users u ON a.user_id = u.id 
            ORDER BY a.created_at DESC LIMIT 100
        ");

        return $this->render('admin/audit', [
            'title' => 'Audit Logs - SuperAdmin',
            'logs' => $logs
        ]);
    }
}
