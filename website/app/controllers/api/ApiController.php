<?php

namespace app\controllers\api;

use core\Controller;

/**
 * Base controller for the JSON API consumed by the mobile app.
 *
 * Handles JSON responses, bearer-token auth, and CORS.
 */
class ApiController extends Controller
{
    public string $layout = '';

    /** Send a JSON response and stop. */
    protected function json($data, int $status = 200)
    {
        $this->cors();
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function success($data = [], string $message = '', int $status = 200)
    {
        return $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function error(string $message, int $status = 400, $errors = null)
    {
        $body = ['success' => false, 'message' => $message];
        if ($errors !== null) {
            $body['errors'] = $errors;
        }
        return $this->json($body, $status);
    }

    /** Current user (row array) from `Authorization: Bearer <token>`, or null. */
    protected function user(): ?array
    {
        $token = $this->bearerToken();
        if (!$token) {
            return null;
        }
        $user = app()->db->table('users')->where('api_token', $token)->first();
        return $user ?: null;
    }

    /** Authenticated user or a 401 JSON response. */
    protected function requireAuth(): array
    {
        $user = $this->user();
        if (!$user) {
            $this->error('Unauthenticated. Please log in.', 401);
        }
        return $user;
    }

    /**
     * Resolve the studio id for the authenticated user via the studio they
     * own (`studios.user_id`). Mirrors the web app's
     * AppBaseController::getStudioData() so mobile sees the same data as the
     * web app. `users.studio_id` was removed — the owner link is the single
     * source of truth.
     */
    protected function studioId(): int
    {
        $user = $this->user();
        if (!$user) {
            return 0;
        }

        $studio = app()->db->table('studios')->where('user_id', (int)$user['id'])->first();
        return $studio ? (int)$studio['id'] : 0;
    }

    /** Insert an automatic notification for the current studio. */
    protected function notify(string $title, string $message, string $type = 'system'): void
    {
        $studioId = $this->studioId();
        if ($studioId <= 0) {
            return;
        }
        app()->db->table('notifications')->insert([
            'uuid' => $this->uuid(),
            'studio_id' => $studioId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }

    protected function bearerToken(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
        if (preg_match('/Bearer\s+(\S+)/i', $header, $m)) {
            return $m[1];
        }
        return null;
    }

    protected function issueToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /** Strip secrets before sending a user record to the client. */
    protected function publicUser(array $user): array
    {
        unset($user['password'], $user['two_factor_secret'], $user['verify_token']);
        return $user;
    }

    protected function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    private function cors(): void
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
}
