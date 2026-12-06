<?php

namespace app\services;

/**
 * Shared formatting helpers for the mobile API.
 * Keeps order/customer/payment serialization consistent across endpoints.
 */
class DataFormatter
{
    /**
     * Map a DB order status to the display status used by the mobile app.
     */
    public static function orderStatus(string $raw): string
    {
        $s = strtolower(trim($raw));
        return match ($s) {
            'ready', 'completed', 'delivered', 'quality_check', 'ready_for_pickup' => 'Ready',
            'sewing', 'in_progress', 'pending', 'queued', 'booked', 'first_fitting', 'alterations' => 'Sewing',
            'cutting', 'measured', 'measuring', 'draft', 'measurements_taken', 'fabric_received' => 'Cutting',
            'fitting', 'fittings' => 'Fitting',
            'overdue' => 'Overdue',
            'cancelled', 'canceled' => 'Cancelled',
            default => 'Sewing',
        };
    }

    /**
     * Whether an order is in a final state (should not count as active).
     */
    public static function isOrderFinal(string $raw): bool
    {
        return in_array(strtolower(trim($raw)), ['delivered', 'completed', 'cancelled', 'canceled'], true);
    }

    /**
     * Serialize an order row (joined with customers.name AS customer_name)
     * into the shape the mobile app consumes.
     */
    public static function formatOrder(array $o): array
    {
        $total = (float)($o['total_amount'] ?? 0);
        $paid = (float)($o['amount_paid'] ?? 0);
        $description = trim((string)($o['description'] ?? ''));
        $item = $description !== '' ? $description : (string)($o['garment_type'] ?? 'Garment');

        return [
            'id' => $o['uuid'] ?? (string)($o['id'] ?? ''),
            'customer' => $o['customer_name'] ?? 'Guest',
            'customer_id' => (int)($o['customer_id'] ?? 0),
            'item' => $item,
            'garment_type' => $o['garment_type'] ?? null,
            'quantity' => (int)($o['quantity'] ?? 1),
            'due' => $o['due_date'] ?? null,
            'total_amount' => round($total, 2),
            'amount_paid' => round($paid, 2),
            'balance' => round($total - $paid, 2),
            'status' => self::orderStatus((string)($o['status'] ?? 'pending')),
            'priority' => $o['priority'] ?? 'normal',
            'order_number' => $o['order_number'] ?? null,
        ];
    }

    /**
     * Serialize an order row into a dashboard schedule item.
     */
    public static function formatScheduleItem(array $o): array
    {
        $description = trim((string)($o['description'] ?? ''));
        return [
            'id' => $o['uuid'] ?? (string)($o['id'] ?? ''),
            'time' => self::dueLabel($o['due_date'] ?? null),
            'title' => $o['customer_name'] ?? 'Customer',
            'sub' => $description !== '' ? $description : self::orderStatus((string)($o['status'] ?? 'pending')),
            'tone' => 'iris',
        ];
    }

    /**
     * Initials (max two) from a person's name, e.g. "Amara Okafor" => "AO".
     */
    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            if ($p !== '') {
                $initials .= mb_strtoupper(mb_substr($p, 0, 1));
            }
        }
        return $initials !== '' ? $initials : '?';
    }

    /**
     * Deterministic avatar colour from a palette, keyed by list index.
     */
    public static function avatarColor(int $index): string
    {
        $palette = ['#0E7A66', '#C0714A', '#3F8C74', '#6B6672', '#0A5647', '#9A6A3F'];
        return $palette[$index % count($palette)];
    }

    private static function dueLabel(?string $date): string
    {
        if (!$date) {
            return '—';
        }
        if ($date === date('Y-m-d')) {
            return 'Today';
        }
        if ($date === date('Y-m-d', strtotime('+1 day'))) {
            return 'Tomorrow';
        }
        $ts = strtotime($date);
        return $ts ? date('j M', $ts) : (string)$date;
    }
}
