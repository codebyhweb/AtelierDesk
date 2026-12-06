<?php

namespace app\controllers\api;

use core\Request;

/**
 * Billing & plans for the mobile app.
 * Mirrors the web app's BillingController: subscription, plans, invoices,
 * billing details + plan switching / auto-renew toggles.
 */
class BillingController extends ApiController
{
    /** GET /api/billing — subscription, plans, billing details, invoices. */
    public function index()
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $db = app()->db;

        $subscription = $this->currentSubscription($studioId, true);

        $plans = $db->table('plans')->orderBy('price', 'ASC')->get();
        $planOut = [];
        foreach ($plans as $p) {
            $planOut[] = [
                'id' => (int)$p['id'],
                'name' => $p['name'],
                'price' => round((float)$p['price'], 2),
                'price_yearly' => round((float)($p['price_yearly'] ?? 0), 2),
                'features' => $this->featureList($p['features'] ?? ''),
                'features_json' => json_decode($p['features_json'] ?? '{}', true) ?: null,
            ];
        }

        $details = $db->table('billing_details')->where('studio_id', $studioId)->first();
        $studio = $db->table('studios')->find($studioId);

        $invoices = $db->table('invoices')->where('studio_id', $studioId)->orderBy('created_at', 'DESC')->get();
        $invoiceOut = [];
        foreach ($invoices as $inv) {
            $invoiceOut[] = [
                'id' => $inv['uuid'] ?? (string)$inv['id'],
                'amount' => round((float)$inv['amount'], 2),
                'status' => $inv['status'] ?? 'pending',
                'due_date' => $inv['due_date'] ?? null,
                'paid_at' => $inv['paid_at'] ?? null,
                'created_at' => $inv['created_at'] ?? null,
            ];
        }

        return $this->success([
            'subscription' => $subscription,
            'plans' => $planOut,
            'billing_details' => $details
                ? ['address' => $details['address'] ?? '', 'tax_id' => $details['tax_id'] ?? '']
                : null,
            // The studio's business details double as the billing details.
            'business' => $studio
                ? [
                    'name' => $studio['name'] ?? '',
                    'email' => $studio['email'] ?? '',
                    'phone' => $studio['phone'] ?? '',
                    'address' => $studio['address'] ?? '',
                ]
                : null,
            'invoices' => $invoiceOut,
        ]);
    }

    /** POST /api/billing/plan — change the subscription plan. */
    public function changePlan(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $db = app()->db;
        $body = $request->getBody();
        $planId = (int)($body['plan_id'] ?? 0);
        $plan = $db->table('plans')->find($planId);
        if (!$plan) {
            return $this->error('Plan not found.', 404);
        }

        $this->currentSubscription($studioId, true); // ensure a row exists
        $db->table('subscriptions')->where('studio_id', $studioId)->update(['plan_id' => $planId]);

        if ((float)$plan['price'] > 0) {
            $db->table('invoices')->insert([
                'uuid' => $this->uuid(),
                'studio_id' => $studioId,
                'amount' => (float)$plan['price'],
                'status' => 'paid',
                'due_date' => date('Y-m-d'),
                'paid_at' => date('Y-m-d H:i:s'),
            ]);
            \app\services\NotificationService::fire(
                $studioId,
                'payment_received',
                'Plan payment',
                'You subscribed to ' . $plan['name'] . ' (₦' . number_format((float)$plan['price']) . ').',
                []
            );
        }

        return $this->success(
            ['subscription' => $this->currentSubscription($studioId)],
            'Plan updated to ' . $plan['name'] . '.'
        );
    }

    /**
     * POST /api/billing/quote — prorated quote for checkout.
     * Accepts {plan_id, billing_cycle, months?}. Returns {new_cost, credit, charge}.
     */
    public function quote(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $body = $request->getBody();
        $planId = (int)($body['plan_id'] ?? 0);
        $cycle = strtolower(trim((string)($body['billing_cycle'] ?? 'monthly')));
        if (!in_array($cycle, ['monthly', 'yearly'], true)) {
            $cycle = 'monthly';
        }
        $months = max(1, min(12, (int)($body['months'] ?? 1)));

        $plan = app()->db->table('plans')->find($planId);
        if (!$plan) {
            return $this->error('Plan not found.', 404);
        }

        return $this->success(['quote' => $this->quoteFor($studioId, $plan, $cycle, $months)]);
    }

    /**
     * POST /api/billing/subscribe — checkout.
     * Accepts {plan_id, billing_cycle: 'monthly'|'yearly', months?}.
     * Monthly: monthly price × months (1–12). Yearly: the plan's yearly price.
     * If there's a running paid subscription on another plan, the unused time is
     * credited toward the new plan (Netflix-style proration) and only the
     * difference is charged.
     */
    public function subscribe(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $db = app()->db;
        $body = $request->getBody();
        $planId = (int)($body['plan_id'] ?? 0);
        $cycle = strtolower(trim((string)($body['billing_cycle'] ?? 'monthly')));
        if (!in_array($cycle, ['monthly', 'yearly'], true)) {
            $cycle = 'monthly';
        }
        $months = max(1, min(12, (int)($body['months'] ?? 1)));

        $plan = $db->table('plans')->find($planId);
        if (!$plan) {
            return $this->error('Plan not found.', 404);
        }

        if ($cycle === 'yearly') {
            $endDate = date('Y-m-d', strtotime('+12 months'));
        } else {
            $endDate = date('Y-m-d', strtotime("+{$months} months"));
        }

        $quote = $this->quoteFor($studioId, $plan, $cycle, $months);

        $this->currentSubscription($studioId, true); // ensure a row exists
        $db->table('subscriptions')->where('studio_id', $studioId)->update([
            'plan_id' => $planId,
            'billing_cycle' => $cycle,
            'billing_amount' => $quote['new_cost'],
            'status' => 'active',
            'start_date' => date('Y-m-d'),
            'end_date' => $endDate,
        ]);

        if ($quote['charge'] > 0) {
            $db->table('invoices')->insert([
                'uuid' => $this->uuid(),
                'studio_id' => $studioId,
                'amount' => $quote['charge'],
                'status' => 'paid',
                'due_date' => date('Y-m-d'),
                'paid_at' => date('Y-m-d H:i:s'),
            ]);
            \app\services\NotificationService::fire(
                $studioId,
                'payment_received',
                'Plan payment',
                'You subscribed to ' . $plan['name'] . ' (' . $cycle . ', ' . '₦' . number_format($quote['charge']) . ').',
                []
            );
        } elseif ($quote['new_cost'] > 0 && $quote['credit'] > 0) {
            \app\services\NotificationService::fire(
                $studioId,
                'payment_received',
                'Plan updated',
                'You moved to ' . $plan['name'] . ' — ₦' . number_format($quote['credit']) . ' credit applied.',
                []
            );
        }

        return $this->success(
            [
                'subscription' => $this->currentSubscription($studioId),
                'quote' => $quote,
            ],
            'You are now on the ' . $plan['name'] . ' plan.'
        );
    }

    /** POST /api/billing/renew — toggle auto-renew. */
    public function toggleRenew(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $body = $request->getBody();
        $auto = !empty($body['auto_renew']);
        $this->currentSubscription($studioId, true);
        app()->db->table('subscriptions')->where('studio_id', $studioId)->update(['auto_renew' => $auto ? 1 : 0]);
        return $this->success(['auto_renew' => $auto], 'Auto-renew updated.');
    }

    /** POST /api/billing/details — save billing details. */
    public function saveDetails(Request $request)
    {
        $user = $this->requireAuth();
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return $this->error('No studio linked to this account.', 422);
        }
        $db = app()->db;
        $body = $request->getBody();
        $address = trim((string)($body['address'] ?? ''));
        $taxId = trim((string)($body['tax_id'] ?? ''));

        $existing = $db->table('billing_details')->where('studio_id', $studioId)->first();
        if ($existing) {
            $db->table('billing_details')->where('studio_id', $studioId)->update(['address' => $address, 'tax_id' => $taxId]);
        } else {
            $db->table('billing_details')->insert(['studio_id' => $studioId, 'address' => $address, 'tax_id' => $taxId]);
        }

        return $this->success(
            ['billing_details' => ['address' => $address, 'tax_id' => $taxId]],
            'Billing details saved.'
        );
    }

    // ---- helpers ----

    /**
     * Prorated quote for a checkout: full new-period cost, credit from the
     * current running subscription (if any), and the amount actually due.
     */
    private function quoteFor(int $studioId, array $plan, string $cycle, int $months): array
    {
        $monthly = (float)($plan['price'] ?? 0);
        $yearly = (float)($plan['price_yearly'] ?? 0);
        $newCost = $cycle === 'yearly' ? $yearly : $monthly * $months;

        $credit = 0.0;
        $current = $this->currentSubscription($studioId);
        if ($current && (int)$current['plan_id'] !== (int)$plan['id']) {
            $credit = $this->creditFor($current);
        }

        return [
            'new_cost' => round($newCost, 2),
            'credit' => round($credit, 2),
            'charge' => round(max(0, $newCost - $credit), 2),
        ];
    }

    /** Unused value of a running paid subscription, prorated by remaining days. */
    private function creditFor(?array $current): float
    {
        if (!$current || (float)($current['billing_amount'] ?? 0) <= 0) {
            return 0.0;
        }
        $start = strtotime($current['start_date'] ?? '');
        $end = strtotime($current['end_date'] ?? '');
        if (!$start || !$end || $end <= $start) {
            return 0.0;
        }
        $totalDays = ($end - $start) / 86400;
        if ($totalDays <= 0) {
            return 0.0;
        }
        $usedDays = max(0, (time() - $start) / 86400);
        $remaining = max(0, 1 - ($usedDays / $totalDays));
        return round((float)$current['billing_amount'] * $remaining, 2);
    }

    private function currentSubscription(int $studioId, bool $ensure = false): ?array
    {
        $db = app()->db;
        $row = $db->query(
            "SELECT s.*, p.name AS plan_name, p.price AS plan_price, p.price_yearly AS plan_price_yearly, p.features, p.features_json
             FROM subscriptions s JOIN plans p ON s.plan_id = p.id
             WHERE s.studio_id = ? ORDER BY s.id DESC LIMIT 1",
            [$studioId]
        )->fetch();
        if ($row) {
            return $this->serializeSub($row);
        }
        if (!$ensure) {
            return null;
        }
        $free = $db->table('plans')->where('name', 'Free')->first();
        $db->table('subscriptions')->insert([
            'studio_id' => $studioId,
            'plan_id' => $free['id'] ?? 1,
            'status' => 'active',
            'start_date' => date('Y-m-d'),
            'auto_renew' => 1,
        ]);
        return $this->currentSubscription($studioId);
    }

    private function serializeSub(array $s): array
    {
        return [
            'plan_id' => (int)($s['plan_id'] ?? 0),
            'plan_name' => $s['plan_name'] ?? 'Free',
            'price' => round((float)($s['plan_price'] ?? 0), 2),
            'price_yearly' => round((float)($s['plan_price_yearly'] ?? 0), 2),
            'features' => $this->featureList($s['features'] ?? ''),
            'features_json' => json_decode($s['features_json'] ?? '{}', true) ?: null,
            'status' => $s['status'] ?? 'active',
            'auto_renew' => (bool)($s['auto_renew'] ?? 1),
            'billing_cycle' => $s['billing_cycle'] ?? 'monthly',
            'billing_amount' => round((float)($s['billing_amount'] ?? 0), 2),
            'start_date' => $s['start_date'] ?? null,
            'end_date' => $s['end_date'] ?? null,
        ];
    }

    private function featureList(string $raw): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
}
