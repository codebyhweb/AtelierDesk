<?php

namespace app\models;

use core\DbModel;

class Payment extends DbModel
{
    public int $id = 0;
    public string $uuid = '';
    public int $order_id = 0;
    public float $amount = 0.0;
    public string $payment_method = '';
    public ?string $created_at = '';

    public static function tableName(): string
    {
        return 'payments';
    }

    public function attributes(): array
    {
        return ['uuid', 'order_id', 'amount', 'payment_method'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'uuid' => [self::RULE_REQUIRED],
            'order_id' => [self::RULE_REQUIRED],
            'amount' => [self::RULE_REQUIRED],
            'payment_method' => [self::RULE_REQUIRED],
        ];
    }
}
