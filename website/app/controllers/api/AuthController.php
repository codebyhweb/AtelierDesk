<?php

namespace app\controllers\api;

use core\Request;

/**
 * Auth endpoints for the mobile app.
 *
 * Uses token-based auth: login/signup return a bearer token that the
 * client sends with `Authorization: Bearer <token>` on protected routes.
 */
class AuthController extends ApiController
{
    /** POST /api/auth/signup */
    public function signup(Request $request)
    {
        $body = $request->getBody();

        $fullName = trim((string)($body['full_name'] ?? ''));
        $firstName = trim((string)($body['first_name'] ?? ''));
        $lastName = trim((string)($body['last_name'] ?? ''));
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $phone = trim((string)($body['phone'] ?? ''));
        $password = (string)($body['password'] ?? '');
        $username = trim((string)($body['username'] ?? ''));
        $businessName = trim((string)($body['business_name'] ?? ''));

        // Split a single "full name" into first/last when needed.
        if ($firstName === '' && $fullName !== '') {
            $parts = preg_split('/\s+/', $fullName, 2);
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
        }

        // Validate
        $errors = [];
        if ($firstName === '') {
            $errors['full_name'] = 'Full name is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email is required.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $existing = app()->db->table('users')->where('email', $email)->first();

        // An ACTIVE account already exists — direct them to log in.
        if ($existing && (int)$existing['status'] === 1) {
            return $this->error('An account with this email already exists. Please log in.', 422);
        }

        // A PENDING account exists (a previous attempt never verified) — reuse
        // it: resend the code so retrying signup goes straight to verification.
        if ($existing) {
            $code = \app\services\AuthFlow::resend($email);
            $studio = app()->db->table('studios')->where('user_id', (int)$existing['id'])->first() ?: null;
            return $this->success([
                'user' => $this->publicUser($existing),
                'studio' => $studio,
                'requires_verification' => true,
                // Dev convenience: expose the code so the app is usable before
                // email delivery is confirmed. Remove before production.
                'verify_code' => $code,
            ], 'A new verification code has been sent to your email.', 200);
        }

        // Create a PENDING account (status 0) with a verification code.
        [$user, $code] = \app\services\AuthFlow::createPendingUser([
            'email' => $email,
            'phone' => $phone,
            'username' => $username !== '' ? $username : explode('@', $email)[0],
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

        // Create the studio when a business name is provided
        $studio = null;
        if ($businessName !== '') {
            $studioId = $this->createStudio((int)$user['id'], $businessName, $email);
            $studio = app()->db->table('studios')->find($studioId);
        }

        \app\services\AuthFlow::sendVerificationEmail($user);

        return $this->success([
            'user' => $this->publicUser($user),
            'studio' => $studio,
            'requires_verification' => true,
            // Dev convenience: expose the code so the app is usable before
            // email delivery is confirmed. Remove before production.
            'verify_code' => $code,
        ], 'Account created. Please verify your email to activate it.', 201);
    }

    /** POST /api/auth/login */
    public function login(Request $request)
    {
        $body = $request->getBody();
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $password = (string)($body['password'] ?? '');

        $user = app()->db->table('users')->where('email', $email)->first();
        if (!$user || !password_verify($password, $user['password'])) {
            return $this->error('Invalid email or password.', 401);
        }

        if ((int)$user['status'] === 0) {
            return $this->error('Please verify your email address first.', 403);
        }

        // Rotate the token on each login
        $token = $this->issueToken();
        app()->db->table('users')->where('id', $user['id'])->update(['api_token' => $token]);

        $studio = $this->studioFor($user);

        return $this->success([
            'token' => $token,
            'user' => $this->publicUser($user),
            'studio' => $studio,
        ], 'Logged in.');
    }

    /** POST /api/auth/verify */
    public function verify(Request $request)
    {
        $body = $request->getBody();
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $code = trim((string)($body['code'] ?? ''));

        if ($email === '' || $code === '') {
            return $this->error('Email and verification code are required.', 422);
        }

        if (!\app\services\AuthFlow::verify($email, $code)) {
            return $this->error('Invalid or expired verification code.', 400);
        }

        $user = app()->db->table('users')->where('email', $email)->first();

        // Account is now active — issue an API token.
        $token = $this->issueToken();
        app()->db->table('users')->where('id', $user['id'])->update(['api_token' => $token]);

        $studio = $this->studioFor($user);

        return $this->success([
            'token' => $token,
            'user' => $this->publicUser($user),
            'studio' => $studio,
        ], 'Email verified. Welcome to AtelierDesk!');
    }

    /** POST /api/auth/resend-verification */
    public function resendVerification(Request $request)
    {
        $body = $request->getBody();
        $email = strtolower(trim((string)($body['email'] ?? '')));
        if ($email === '') {
            return $this->error('Email is required.', 422);
        }

        $code = \app\services\AuthFlow::resend($email);
        if ($code === null) {
            return $this->error('No pending account found for this email.', 404);
        }

        return $this->success(['verify_code' => $code], 'A new verification code has been sent.');
    }

    /** GET /api/auth/me */
    public function me()
    {
        $user = $this->requireAuth();

        $studio = $this->studioFor($user);

        return $this->success([
            'user' => $this->publicUser($user),
            'studio' => $studio,
        ]);
    }

    /** POST /api/auth/logout */
    public function logout()
    {
        $user = $this->requireAuth();
        app()->db->table('users')->where('id', $user['id'])->update(['api_token' => null]);
        return $this->success([], 'Logged out.');
    }

    /** POST /api/auth/change-password */
    public function changePassword(Request $request)
    {
        $user = $this->requireAuth();
        $body = $request->getBody();

        $current = (string)($body['current_password'] ?? '');
        $new = (string)($body['new_password'] ?? '');

        if (!password_verify($current, $user['password'])) {
            return $this->error('Your current password is incorrect.', 400);
        }
        if (strlen($new) < 8) {
            return $this->error('New password must be at least 8 characters.', 422);
        }
        if ($new === $current) {
            return $this->error('New password must be different from your current password.', 422);
        }

        app()->db->table('users')->where('id', $user['id'])->update([
            'password' => password_hash($new, PASSWORD_DEFAULT),
        ]);

        return $this->success([], 'Password updated successfully.');
    }

    private function studioFor(array $user): ?array
    {
        $studio = app()->db->table('studios')->where('user_id', (int)$user['id'])->first();
        return $studio ?: null;
    }

    private function createStudio(int $userId, string $name, string $email): int
    {
        app()->db->table('studios')->insert([
            'uuid' => $this->uuid(),
            'user_id' => $userId,
            'name' => $name,
            'email' => $email,
            'currency' => 'NGN',
            'setup_completed' => 0,
        ]);
        return (int)app()->db->pdo->lastInsertId();
    }
}
