<?php

namespace app\services;

use core\EmailTemplate;

/**
 * Shared registration & email-verification flow.
 *
 * Used by BOTH the website controllers and the mobile JSON API so the two
 * surfaces behave identically: a signup creates a *pending* account
 * (status 0) with a DB-backed 6-digit verification code, an email is sent,
 * and the account is activated only after the code is confirmed.
 */
class AuthFlow
{
    /** Generate a 6-digit numeric verification code. */
    public static function generateCode(): string
    {
        return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create a pending user row with a fresh verification code.
     *
     * @param array $data user columns (email, password, first_name, …)
     * @return array{0: array, 1: string} [user row, verification code]
     */
    public static function createPendingUser(array $data): array
    {
        $code = self::generateCode();

        app()->db->table('users')->insert(array_merge([
            'uuid' => self::uuid(),
            'referral_code' => strtoupper(substr(md5(uniqid()), 0, 8)),
            'status' => 0,
            'verify_token' => $code,
            'verify_token_expires_at' => date('Y-m-d H:i:s', time() + 24 * 3600),
        ], $data));

        $userId = (int)app()->db->pdo->lastInsertId();
        return [app()->db->table('users')->find($userId), $code];
    }

    /** Email the stored verification code to the user. */
    public static function sendVerificationEmail(array $user): void
    {
        $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        $content = EmailTemplate::loadView('verify', [
            'name' => $name,
            'otp' => $user['verify_token'] ?? '',
        ]);
        mailer()->sendBranded($user['email'], 'Verify your email address', 'Verify your email address', $content);
    }

    /**
     * Confirm a code and activate the account. Returns true when the email
     * is now verified (or was already active).
     */
    public static function verify(string $email, string $code): bool
    {
        $user = app()->db->table('users')->where('email', strtolower(trim($email)))->first();
        if (!$user) {
            return false;
        }
        if ((int)$user['status'] === 1) {
            return true;
        }
        if ($user['verify_token'] === null || !hash_equals((string)$user['verify_token'], trim($code))) {
            return false;
        }
        if (!empty($user['verify_token_expires_at']) && strtotime($user['verify_token_expires_at']) < time()) {
            return false;
        }

        app()->db->table('users')->where('id', $user['id'])->update([
            'status' => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'verify_token' => null,
            'verify_token_expires_at' => null,
        ]);
        return true;
    }

    /**
     * Send a fresh code for a pending account. Returns the new code, or
     * null when there is no pending account for the email.
     */
    public static function resend(string $email): ?string
    {
        $user = app()->db->table('users')->where('email', strtolower(trim($email)))->first();
        if (!$user || (int)$user['status'] === 1) {
            return null;
        }

        $code = self::generateCode();
        app()->db->table('users')->where('id', $user['id'])->update([
            'verify_token' => $code,
            'verify_token_expires_at' => date('Y-m-d H:i:s', time() + 24 * 3600),
        ]);
        $user['verify_token'] = $code;
        self::sendVerificationEmail($user);
        return $code;
    }

    public static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
