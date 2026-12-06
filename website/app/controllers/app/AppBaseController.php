<?php
namespace app\controllers\app;

use core\Controller;

class AppBaseController extends Controller
{
    public string $layout = 'app';

    protected function requireAuth()
    {
        if (\core\Application::isGuest()) {
            session()->setFlash('error', 'Please sign in to access the dashboard.');
            redirect('/auth/signin');
        }
        
        $studio = $this->getStudioData();
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        
        // Check if the Studio is suspended
        if (isset($studio['status']) && $studio['status'] === 'suspended') {
            session()->setFlash('error', 'Your studio account has been suspended. Please contact support.');
            app()->logout();
            redirect('/auth/signin');
            exit;
        }

        if (isset($studio['setup_completed']) && $studio['setup_completed'] == 0 && strpos($uri, '/app/setup') === false) {
            redirect('/app/setup');
        }
    }

    protected $studioCache = null;

    protected function getStudioData()
    {
        if ($this->studioCache) return $this->studioCache;
        
        $user = app()->user;
        $userId = $user->id;

        // Owner: the studio they own (single source of truth).
        $studio = app()->db->table('studios')->where('user_id', $userId)->first();

        // Staff: linked through the `staff` junction table.
        if (!$studio) {
            $link = app()->db->table('staff')->where('user_id', $userId)->first();
            if ($link) {
                $studio = app()->db->table('studios')->find((int)$link['studio_id']) ?: null;
            }
        }

        if (!$studio) {
            app()->db->table('studios')->insert([
                'uuid' => uniqid('std-'),
                'user_id' => $userId,
                'name' => 'My Studio'
            ]);
            $studio = app()->db->table('studios')->where('user_id', $userId)->first();
        }
        $this->studioCache = $studio;
        return $studio;
    }

    protected function notify($title, $message, $type = 'system')
    {
        $db = app()->db;
        $studio = $this->getStudioData();
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
        $db->table('notifications')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);
    }

    protected function logActivity($action, $description = null)
    {
        $db = app()->db;
        $studio = $this->getStudioData();
        $user = app()->user;

        if (!$user || !$studio) return;

        $db->table('activity_logs')->insert([
            'studio_id' => $studio['id'],
            'user_id' => $user->id,
            'action' => $action,
            'description' => $description
        ]);
    }

    public function render($view, $params = [])
    {
        $studio = $this->getStudioData();
        if ($studio) {
            $params['studio'] = $studio;
            
            $db = app()->db;
            $params['unreadNotifications'] = $db->fetchAll("SELECT * FROM notifications WHERE studio_id = ? AND is_read = 0 ORDER BY created_at DESC", [$studio['id']]);
            $params['recentNotifications'] = $db->fetchAll("SELECT * FROM notifications WHERE studio_id = ? ORDER BY created_at DESC LIMIT 5", [$studio['id']]);
        }
        
        $params['appBase'] = $this; // Pass controller to views to use hasPermission()
        
        return parent::render($view, $params);
    }

    public function hasPermission($module)
    {
        $user = app()->user;
        if (!$user) return false;
        
        $role = $user->role ?? 'owner';
        if ($role === 'owner') return true;

        $perms = json_decode($user->permissions ?? '[]', true);
        return in_array($module, $perms);
    }

    protected function requirePermission($module)
    {
        $user = app()->user;

        if (!$user) {
            session()->setFlash('error', 'You must be logged in to access this page.');
            redirect('/auth/signin');
            exit;
        }

        if (!$this->hasPermission($module)) {
            session()->setFlash('error', 'You do not have permission to access this area.');
            redirect('/app/dashboard');
            exit;
        }
    }

    protected function storePrivateImageUpload(array $upload): ?string
    {
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
        ];
        $temporaryPath = $upload['tmp_name'] ?? '';
        $extension = strtolower(pathinfo($upload['name'] ?? '', PATHINFO_EXTENSION));
        $size = (int)($upload['size'] ?? 0);

        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || !isset($mimeTypes[$extension])
            || $size <= 0
            || $size > 5 * 1024 * 1024
            || !is_uploaded_file($temporaryPath)) {
            return null;
        }

        if ((new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath) !== $mimeTypes[$extension]) {
            return null;
        }

        $uploadDirectory = \core\Application::$ROOT_DIR . '/storage/uploads/logos/';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0700, true) && !is_dir($uploadDirectory)) {
            return null;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        return move_uploaded_file($temporaryPath, $uploadDirectory . $filename) ? $filename : null;
    }

    protected function streamPrivateUpload(string $storedPath, string $category): void
    {
        $mimeTypes = [
            'orders' => [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
                'pdf' => 'application/pdf',
                'svg' => 'image/svg+xml',
            ],
            'logos' => [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
            ],
        ];
        $filename = basename(str_replace('\\', '/', $storedPath));
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $expectedMimeType = $mimeTypes[$category][$extension] ?? null;

        if ($expectedMimeType === null || !preg_match('/\A[a-zA-Z0-9_-]{1,120}\.[a-zA-Z0-9]{2,5}\z/', $filename)) {
            http_response_code(404);
            exit;
        }

        $root = \core\Application::$ROOT_DIR;
        $directories = [$root . '/storage/uploads/' . $category];
        if ($category === 'orders') {
            $directories[] = $root . '/public/uploads/orders';
        } else {
            $directories[] = $root . '/public/uploads/logos';
            $directories[] = $root . '/public/uploads';
        }

        $resolvedPath = null;
        foreach ($directories as $directory) {
            $realDirectory = realpath($directory);
            $realPath = realpath($directory . DIRECTORY_SEPARATOR . $filename);
            if ($realDirectory !== false
                && $realPath !== false
                && is_file($realPath)
                && str_starts_with($realPath, $realDirectory . DIRECTORY_SEPARATOR)) {
                $resolvedPath = $realPath;
                break;
            }
        }

        if ($resolvedPath === null || (new \finfo(FILEINFO_MIME_TYPE))->file($resolvedPath) !== $expectedMimeType) {
            http_response_code(404);
            exit;
        }

        $inlineMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        header('Content-Type: ' . $expectedMimeType);
        header('Content-Disposition: ' . (in_array($expectedMimeType, $inlineMimes, true) ? 'inline' : 'attachment') . '; filename="atelierdesk-upload.' . $extension . '"');
        header('Content-Length: ' . filesize($resolvedPath));
        readfile($resolvedPath);
        exit;
    }

    public function hasPlanFeature($feature)
    {
        $studio = $this->getStudioData();
        $db = app()->db;
        $sub = $db->fetchAll("SELECT p.features_json FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.studio_id = {$studio['id']} ORDER BY s.id DESC LIMIT 1");
        
        if (!$sub) return false;
        
        $features = json_decode($sub[0]['features_json'] ?? '{}', true);
        
        if ($feature === 'orders_limit') {
             return $features['orders_limit'] ?? 50;
        }
        
        return isset($features[$feature]) && $features[$feature] == true;
    }
}
