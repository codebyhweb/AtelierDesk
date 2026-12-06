<?php

namespace app\models;

use core\DbModel;

class Customer extends DbModel
{
    public int $id = 0;
    public string $uuid = '';
    public int $studio_id = 0;
    public string $name = '';
    public string $phone = '';
    public string $measurements = '';
    public ?string $created_at = '';

    public static function tableName(): string
    {
        return 'customers';
    }

    public function attributes(): array
    {
        return ['uuid', 'studio_id', 'name', 'phone', 'measurements'];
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
            'name' => [self::RULE_REQUIRED],
        ];
    }
}
