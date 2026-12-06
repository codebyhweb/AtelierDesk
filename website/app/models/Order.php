<?php

namespace app\models;

use core\DbModel;

class Order extends DbModel
{
    public int $id = 0;
    public string $uuid = '';
    public int $studio_id = 0;
    public int $customer_id = 0;
    public string $description = '';
    public float $total_amount = 0.0;
    public float $amount_paid = 0.0;
    public string $status = 'pending';
    public ?string $due_date = null;
    public ?string $created_at = '';

    public static function tableName(): string
    {
        return 'orders';
    }

    public function attributes(): array
    {
        return ['uuid', 'studio_id', 'customer_id', 'description', 'total_amount', 'amount_paid', 'status', 'due_date'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'uuid' => [self::RULE_REQUIRED],
            'studio_id' => [self::RULE_REQUIRED],
            'customer_id' => [self::RULE_REQUIRED],
        ];
    }
}
