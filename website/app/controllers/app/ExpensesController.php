<?php
namespace app\controllers\app;

use core\Request;
use core\Application;

class ExpensesController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $expenses = $db->table('expenses')
            ->where('studio_id', $studio['id'])
            ->orderBy('expense_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        return $this->render('app/expenses', [
            'title' => 'Expenses - AtelierDesk',
            'studio' => $studio,
            'expenses' => $expenses
        ]);
    }

    public function store(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $uuid = \core\helpers\Str::uuid();
        
        $db->table('expenses')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'category' => $body['category'] ?? 'General',
            'amount' => $body['amount'] ?? 0,
            'description' => $body['description'] ?? '',
            'expense_date' => $body['expense_date'] ?? date('Y-m-d')
        ]);

        header('Location: /app/expenses');
        exit;
    }

    public function delete(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $uuid = $request->getRouteParam('uuid');
        
        $db->table('expenses')
            ->where('uuid', $uuid)
            ->where('studio_id', $studio['id'])
            ->delete();

        header('Location: /app/expenses');
        exit;
    }
}
