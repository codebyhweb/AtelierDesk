<?php

namespace app\models;

use core\DbModel;

class Studio extends DbModel
{
    public int $id = 0;
    public string $uuid = '';
    public int $user_id = 0;
    public string $name = '';
    public ?string $created_at = '';

    public static function tableName(): string
    {
        return 'studios';
    }

    public function attributes(): array
    {
        return ['uuid', 'user_id', 'name'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'name' => [self::RULE_REQUIRED],
            'uuid' => [self::RULE_REQUIRED],
            'user_id' => [self::RULE_REQUIRED],
        ];
    }
}
