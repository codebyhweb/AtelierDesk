<?php
namespace app\controllers\admin;

use core\Controller;
use core\Request;
use core\Application;

class AdminPlansController extends Controller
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

        $plans = $db->table('plans')->get();

        return $this->render('admin/plans', [
            'title' => 'Manage Plans - SuperAdmin',
            'plans' => $plans
        ]);
    }

    public function update(Request $request)
    {
        $this->requireSuperAdmin();
        $db = app()->db;

        $body = $request->getBody();
        $planId = $body['plan_id'] ?? null;

        if ($planId) {
            $hasAi = isset($body['feature_ai']) ? true : false;
            $hasReports = isset($body['feature_reports']) ? true : false;
            $ordersLimit = (int)($body['orders_limit'] ?? 50);

            $featuresJson = json_encode([
                'ai' => $hasAi,
                'reports' => $hasReports,
                'orders_limit' => $ordersLimit
            ]);

            $db->pdo->exec("UPDATE plans SET features_json = ".$db->pdo->quote($featuresJson)." WHERE id = " . intval($planId));
            session()->setFlash('success', 'Plans updated successfully.');
        }

        redirect('/manage/plans');
        exit;
    }
}
