<?php
namespace app\controllers\app;

use core\Request;
use core\Application;

class BillingController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        // Get Current Subscription
        $subscription = $db->fetchAll("SELECT s.*, p.name as plan_name, p.price as plan_price, p.features FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.studio_id = {$studio['id']} ORDER BY s.id DESC LIMIT 1");
        $subscription = $subscription[0] ?? null;

        // If no subscription exists, create a default free one
        if (!$subscription) {
            $freePlan = $db->fetchAll("SELECT * FROM plans WHERE name = 'Free' LIMIT 1")[0];
            $db->table('subscriptions')->insert([
                'studio_id' => $studio['id'],
                'plan_id' => $freePlan['id'],
                'status' => 'active',
                'start_date' => date('Y-m-d'),
                'auto_renew' => true
            ]);
            $subscription = $db->fetchAll("SELECT s.*, p.name as plan_name, p.price as plan_price, p.features FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.studio_id = {$studio['id']} ORDER BY s.id DESC LIMIT 1")[0];
        }

        // Get Billing Details
        $billingDetails = $db->table('billing_details')->where('studio_id', $studio['id'])->first();

        // Get All Plans
        $plans = $db->table('plans')->get();

        // Get Invoices
        $invoices = $db->table('invoices')->where('studio_id', $studio['id'])->orderBy('created_at', 'DESC')->get();

        return $this->render('app/billing', [
            'title' => 'Billing & Subscriptions - AtelierDesk',
            'studio' => $studio,
            'subscription' => $subscription,
            'billingDetails' => $billingDetails,
            'plans' => $plans,
            'invoices' => $invoices
        ]);
    }

    public function updatePlan(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $planId = $body['plan_id'] ?? null;

        if ($planId) {
            // Update the subscription plan
            $db->pdo->exec("UPDATE subscriptions SET plan_id = " . intval($planId) . " WHERE studio_id = {$studio['id']}");
            
            // Generate a mock invoice for the upgrade
            $plan = $db->table('plans')->where('id', $planId)->first();
            if ($plan && $plan['price'] > 0) {
                $db->table('invoices')->insert([
                    'uuid' => \core\helpers\Str::uuid(),
                    'studio_id' => $studio['id'],
                    'amount' => $plan['price'],
                    'status' => 'paid',
                    'due_date' => date('Y-m-d'),
                    'paid_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        header('Location: /app/billing');
        exit;
    }

    public function toggleRenew(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        $autoRenew = isset($body['auto_renew']) ? 1 : 0;

        $db->pdo->exec("UPDATE subscriptions SET auto_renew = {$autoRenew} WHERE studio_id = {$studio['id']}");
        
        header('Location: /app/billing');
        exit;
    }

    public function updateDetails(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $body = $request->getBody();
        
        $existing = $db->table('billing_details')->where('studio_id', $studio['id'])->first();
        if ($existing) {
            $db->pdo->exec("UPDATE billing_details SET address = ".$db->pdo->quote($body['address']).", tax_id = ".$db->pdo->quote($body['tax_id'])." WHERE studio_id = {$studio['id']}");
        } else {
            $db->table('billing_details')->insert([
                'studio_id' => $studio['id'],
                'address' => $body['address'] ?? '',
                'tax_id' => $body['tax_id'] ?? ''
            ]);
        }
        
        header('Location: /app/billing');
        exit;
    }

    /** GET /app/billing/receipt/{uuid} — subscription payment receipt. */
    public function receipt(Request $request, $invoice_uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $invoice = $db->table('invoices')->where('uuid', $invoice_uuid)->where('studio_id', $studio['id'])->first();
        if (!$invoice) {
            redirect('/app/billing');
            return;
        }

        $sub = $db->fetchAll(
            "SELECT s.*, p.name AS plan_name, p.price AS plan_price
             FROM subscriptions s JOIN plans p ON s.plan_id = p.id
             WHERE s.studio_id = ? ORDER BY s.id DESC LIMIT 1",
            [$studio['id']]
        )[0] ?? null;

        return $this->render('app/billing_receipt', [
            'title' => 'Receipt - AtelierDesk',
            'studio' => $studio,
            'invoice' => $invoice,
            'subscription' => $sub,
        ]);
    }
}
