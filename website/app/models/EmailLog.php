<?php

namespace app\models;

use core\DbModel;

class EmailLog extends DbModel
{
    public int $id = 0;
    public string $recipient = '';
    public string $subject = '';
    public string $body = '';
    public string $status = '';
    public string $error_message = '';
    public ?string $created_at = '';

    public static function tableName(): string
    {
        return 'email_logs';
    }

    public function attributes(): array
    {
        return ['recipient', 'subject', 'body', 'status', 'error_message'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }
}
