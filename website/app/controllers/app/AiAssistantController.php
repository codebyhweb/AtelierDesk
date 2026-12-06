<?php
namespace app\controllers\app;

use core\Request;
use core\Application;

class AiAssistantController extends AppBaseController
{
    private $apiKey;

    public function __construct()
    {
        $this->apiKey = $_ENV['DEEPSEEK_API_KEY'] ?? '';
    }

    public function index()
    {
        $this->requireAuth();
        if (!$this->hasPlanFeature('ai')) {
            session()->setFlash('error', 'Your current plan does not include the AI Assistant. Please upgrade.');
            redirect('/app/billing');
            exit;
        }
        
        $studio = $this->getStudioData();

        return $this->render('app/ai_assistant', [
            'title' => 'AI Assistant - AtelierDesk',
            'studio' => $studio,
            'apiKeyConfigured' => !empty($this->apiKey)
        ]);
    }

    public function analyze(Request $request)
    {
        $this->requireAuth();
        if (!$this->hasPlanFeature('ai')) {
            return $this->jsonResponse(['error' => 'Your current plan does not include the AI Assistant.']);
        }
        
        $studio = $this->getStudioData();
        $db = app()->db;
        $body = $request->getBody();
        $task = $body['task'] ?? '';

        if (empty($this->apiKey)) {
            return $this->jsonResponse(['error' => 'DeepSeek API Key is not configured in .env file.']);
        }

        $prompt = "";
        $contextData = [];

        // Gather context based on the task
        switch ($task) {
            case 'suggest_prices':
                $garments = $db->fetchAll("SELECT garment_type, AVG(total_amount) as avg_price FROM orders WHERE studio_id = {$studio['id']} GROUP BY garment_type");
                $prompt = "You are a pricing assistant for a tailoring studio named {$studio['name']}. Based on these past averages, suggest a starting price for a generic 'Suit', 'Agbada', and 'Senator'.\nData: " . json_encode($garments);
                break;
            case 'estimate_delivery':
                $activeOrders = $db->fetchAll("SELECT status, due_date FROM orders WHERE studio_id = {$studio['id']} AND status != 'completed'");
                $prompt = "You are a production manager for a tailoring studio. We have " . count($activeOrders) . " active orders. Given this load, if a customer orders a standard outfit today, what is a realistic estimated delivery date (in days)? Provide a short explanation.";
                break;
            case 'summarize_orders':
                $orders = $db->fetchAll("SELECT status, COUNT(*) as count FROM orders WHERE studio_id = {$studio['id']} GROUP BY status");
                $prompt = "Summarize the current order statuses for a tailoring studio in one friendly, motivating paragraph.\nData: " . json_encode($orders);
                break;
            case 'write_message':
                $prompt = "Write a polite SMS (max 160 characters) to a customer letting them know their outfit is ready for pickup at {$studio['name']}.";
                break;
            case 'predict_busy':
                $sales = $db->fetchAll("SELECT MONTH(created_at) as month, COUNT(*) as order_count FROM orders WHERE studio_id = {$studio['id']} GROUP BY month");
                $prompt = "Based on this monthly order volume, predict which upcoming month will be our busiest and why. Suggest a marketing idea for it.\nData: " . json_encode($sales);
                break;
            case 'analyze_profits':
                $sales = $db->fetchAll("SELECT SUM(amount) as t FROM payments JOIN orders o ON payments.order_id = o.id WHERE o.studio_id = {$studio['id']}")[0]['t'] ?? 0;
                $expenses = $db->fetchAll("SELECT SUM(amount) as t FROM expenses WHERE studio_id = {$studio['id']}")[0]['t'] ?? 0;
                $profit = $sales - $expenses;
                $prompt = "You are a financial advisor. Our tailoring studio has Total Sales of ₦$sales and Total Expenses of ₦$expenses, giving a Net Profit of ₦$profit. Provide a 3-sentence financial health analysis.";
                break;
            case 'suggest_inventory':
                $inventory = $db->fetchAll("SELECT name, quantity, minimum_stock FROM inventory WHERE studio_id = {$studio['id']} AND quantity <= minimum_stock");
                $prompt = "Here are our low-stock inventory items: " . json_encode($inventory) . ". Give a 2-sentence recommendation on what to restock first and why.";
                break;
            case 'overdue_accounts':
                $overdue = $db->fetchAll("SELECT c.name, (o.total_amount - o.amount_paid) as balance FROM orders o JOIN customers c ON o.customer_id = c.id WHERE o.studio_id = {$studio['id']} AND (o.total_amount - o.amount_paid) > 0 ORDER BY balance DESC LIMIT 5");
                $prompt = "Here are the top 5 customers with overdue balances: " . json_encode($overdue) . ". Draft a professional, polite collection message we can send to them.";
                break;
            default:
                return $this->jsonResponse(['error' => 'Invalid task specified.']);
        }

        // Call DeepSeek API
        $response = $this->callDeepSeek($prompt);

        if ($response['success']) {
            return $this->jsonResponse(['result' => $response['text']]);
        } else {
            return $this->jsonResponse(['error' => $response['error']]);
        }
    }

    private function callDeepSeek($prompt)
    {
        $ch = curl_init('https://api.deepseek.com/v1/chat/completions');
        
        $data = [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful AI assistant built specifically for a tailoring and fashion studio management application.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.7
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $responseData = json_decode($response, true);
            return [
                'success' => true,
                'text' => $responseData['choices'][0]['message']['content'] ?? 'No response content.'
            ];
        }

        return [
            'success' => false,
            'error' => 'API request failed with status ' . $httpCode . '. Response: ' . $response
        ];
    }

    private function jsonResponse($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
