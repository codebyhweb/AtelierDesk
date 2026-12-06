<?php

declare(strict_types=1);

/* 
 * Hweb Sync - The Ultimate Deployment Bridge
 * Company: H-Web Technologies Limited
 * Version: 1.2.0 (Performance & Stability Edition)
 */

/* ============ CONFIG ============ */

define('ACCESS_TOKENS', [
    'hweb' => 'admin',  // <--- CHANGE THIS AND USE IN VS CODE
]);

define('ALLOW_SHELL', true);
define('SYNC_ROOT', realpath(__DIR__));
define('BACKUP_DIR', __DIR__ . '/.hweb-backups');
define('LOG_FILE', __DIR__ . '/.hwebsync.log');
/* ================================= */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('memory_limit', '512M');
ini_set('max_execution_time', '300');
ini_set('post_max_size', '100M');
ini_set('upload_max_filesize', '100M');

header('Content-Type: application/json');

/* ---------- AUTHENTICATION CORE ---------- */

// Read the raw request body ONCE, up-front, so authentication can fall back to a
// token embedded in the JSON payload. Some shared hosts (suPHP / CGI / LiteSpeed)
// strip EVERY header before PHP sees it, so the body is the only guaranteed channel.
$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody, true);
if (!is_array($input)) $input = [];
$jsonError = json_last_error();

function stripBearer(string $value): string
{
    return preg_replace('/^Bearer\s+/i', '', trim($value)) ?? trim($value);
}

function getAuthToken(array $input): string
{
    // 1. Standard getallheaders (Apache module / some FastCGI builds)
    if (function_exists('getallheaders')) {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        if (isset($headers['authorization'])) return stripBearer($headers['authorization']);
        // Custom headers are never stripped by CGI/suPHP/LiteSpeed
        if (isset($headers['x-hweb-token'])) return trim($headers['x-hweb-token']);
        if (isset($headers['x-auth-token'])) return trim($headers['x-auth-token']);
    }

    // 2. Try $_SERVER (Backup for Nginx/CGI)
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($authHeader) return stripBearer($authHeader);

    // 3. Custom header via $_SERVER
    $xToken = $_SERVER['HTTP_X_HWEB_TOKEN'] ?? $_SERVER['REDIRECT_HTTP_X_HWEB_TOKEN']
           ?? $_SERVER['HTTP_X_AUTH_TOKEN'] ?? $_SERVER['REDIRECT_HTTP_X_AUTH_TOKEN'] ?? '';
    if ($xToken) return trim($xToken);

    // 4. Final fallback: token embedded in the JSON body
    if (isset($input['token']) && is_string($input['token']) && $input['token'] !== '') {
        return trim($input['token']);
    }

    return '';
}

$token = getAuthToken($input);
$role = ACCESS_TOKENS[$token] ?? null;

function respond($data, int $code = 200)
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

if (!$role) {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $headersLower = array_change_key_case($headers, CASE_LOWER);
    respond([
        'error' => 'H-Web Security: Unauthorized Access',
        'debug' => [
            'received_token_length' => strlen($token),
            'method' => $_SERVER['REQUEST_METHOD'],
            'content_length' => $_SERVER['CONTENT_LENGTH'] ?? 0,
            'has_auth_header' => isset($headersLower['authorization']) || isset($headersLower['x-hweb-token']) || isset($headersLower['x-auth-token']) || isset($_SERVER['HTTP_AUTHORIZATION']) || isset($_SERVER['HTTP_X_HWEB_TOKEN']),
            'body_has_token' => isset($input['token']),
            'received_headers' => array_keys($headersLower),
            'php_sapi' => PHP_SAPI
        ]
    ], 401);
}

/* ---------- HELPERS ---------- */

function logAction($msg)
{
    file_put_contents(LOG_FILE, date('c') . ' [' . ($GLOBALS['role'] ?? '?') . '] ' . $msg . PHP_EOL, FILE_APPEND);
}

function safePath(string $path): string
{
    // 1. Normalize all backslashes to forward slashes (Fix for Windows clients)
    $path = str_replace('\\', '/', $path);
    // 2. Prevent directory traversal
    $path = str_replace(['../', '..\\'], '', $path);
    return SYNC_ROOT . '/' . ltrim($path, '/');
}

function loadIgnore(): array
{
    $file = SYNC_ROOT . '/.hwebignore';
    $rules = [];
    if (file_exists($file)) {
        $rules = array_filter(array_map('trim', file($file)));
    }
    return $rules;
}

function ignored(string $path, array $rules): bool
{
    // === HARD BLOCKLIST — these are NEVER synced, regardless of .hwebignore. ===
    // .env (and its variants) holds DB credentials / APP_KEY / mail passwords and
    // must never be pushed to or pulled from the server. Internal sync state is
    // excluded as well so it can't leak or be clobbered.
    $protected = [
        '.env',
        '.env.local',
        '.env.production',
        '.env.staging',
        '.hwebsync.json',
        '.hwebsync-cache.json',
        '.hweb-backups',
        '.hweb-snapshots',
        '.hwebsync.log',
    ];
    foreach ($protected as $p) {
        if ($path === $p || str_starts_with($path, $p . '/')) return true;
    }

    // === .hwebignore rules ===
    foreach ($rules as $rule) {
        $rule = trim($rule);
        if ($rule === '' || str_starts_with($rule, '#')) continue;

        if (str_ends_with($rule, '/**')) {                       // "folder/**"
            $base = rtrim(substr($rule, 0, -3), '/');
            if ($path === $base || str_starts_with($path, $base . '/')) return true;
        } elseif (str_ends_with($rule, '/*')) {                  // "folder/*"
            $base = rtrim(substr($rule, 0, -2), '/');
            if (str_starts_with($path, $base . '/')) return true;
        } elseif (str_ends_with($rule, '/')) {                   // "folder/"
            $base = rtrim($rule, '/');
            if ($path === $base || str_starts_with($path, $base . '/')) return true;
        } elseif (strpbrk($rule, '*?[') !== false) {             // glob pattern
            if (fnmatch($rule, $path) || fnmatch($rule, basename($path))) return true;
        } else {                                                 // exact file/dir
            if ($path === $rule || str_starts_with($path, $rule . '/')) return true;
        }
    }
    return false;
}

function pruneBackups()
{
    if (!is_dir(BACKUP_DIR)) return;
    $backups = array_diff(scandir(BACKUP_DIR), ['.', '..']);
    sort($backups); // Oldest first
    while (count($backups) > 3) {
        $oldest = array_shift($backups);
        $path = BACKUP_DIR . '/' . $oldest;
        if (is_dir($path)) {
            // Recursive delete
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $fileinfo) {
                $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                @$todo($fileinfo->getPathname());
            }
            @rmdir($path);
        }
    }
}

/* ---------- ROUTER ---------- */

$action = $input['action'] ?? '';

if ($rawBody !== '' && $jsonError !== JSON_ERROR_NONE) {
    respond([
        'error' => 'H-Web Security: Malformed JSON payload',
        'debug' => [
            'json_error' => json_last_error_msg(),
            'received_length' => strlen($rawBody),
            'content_length_header' => $_SERVER['CONTENT_LENGTH'] ?? 0
        ]
    ], 400);
}

try {
    switch ($action) {
        case 'ping':
            respond(['status' => 'online', 'company' => 'H-Web Technologies', 'role' => $role]);
            break;
        case 'status':
            status();
            break;
        case 'push':
            push();
            break;
        case 'push_chunk':
            pushChunk();
            break;
        case 'pull':
            pull();
            break;
        case 'get_file':
            getFile();
            break;
        case 'exec':
            execCommand();
            break;
        case 'db_query':
            dbQuery();
            break;
        case 'maintenance':
            toggleMaintenance();
            break;
        case 'env_get':
            envGet();
            break;
        case 'env_set':
            envSet();
            break;
        case 'run_task':
            runTask();
            break;
        case 'chmod':
            setPermissions();
            break;
        case 'archive':
            handleArchive();
            break;
        case 'snapshot':
            handleSnapshot();
            break;
        case 'error_log':
            getErrorLog();
            break;
        case 'delete_files':
            deleteFiles();
            break;
        case 'db_tables':
            listTables();
            break;
        case 'db_row_action':
            handleDbRow();
            break;
        case 'db_schema':
            getTableSchema();
            break;
        case 'db_import':
            importSqlFile();
            break;
        case 'db_maintenance':
            databaseMaintenance();
            break;
        case 'db_search':
            globalDbSearch();
            break;
        case 'find':
            findFiles();
            break;
        case 'prune':
            pruneSystem();
            break;
        case 'php_info':
            getPhpInfo();
            break;
        case 'monitor':
            getSystemMonitor();
            break;
        case 'db_export':
            exportDatabase();
            break;
        case 'security_audit':
            runSecurityAudit();
            break;
        case 'cron_manage':
            handleCron();
            break;
        case 'tail_advanced':
            getAdvancedTail();
            break;
        default:
            respond(['error' => 'Invalid action: ' . $action], 400);
    }
} catch (Throwable $e) {
    respond(['error' => $e->getMessage()], 500);
}

/* ---------- ACTIONS ---------- */

function status()
{
    $files = [];
    $ignore = loadIgnore();
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(SYNC_ROOT, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if (!$file->isFile()) continue;
        $rel = str_replace([SYNC_ROOT . '/', SYNC_ROOT . '\\'], '', $file->getPathname());
        $rel = str_replace('\\', '/', $rel);
        if (ignored($rel, $ignore)) continue;
        $files[$rel] = sha1_file($file->getPathname());
    }
    respond(['files' => $files]);
}

function push()
{
    global $role, $input;
    if ($role === 'read') respond(['error' => 'Read-only access'], 403);
    $ignore = loadIgnore();
    $written = [];
    $backupId = date('Y-m-d_His_') . bin2hex(random_bytes(2));

    // Prune before starting a new one
    pruneBackups();

    foreach ($input['files'] ?? [] as $path => $content) {
        $path = str_replace(['\\', '../'], ['/', ''], $path); // Defensive normalization
        if (ignored($path, $ignore)) continue;

        $full = safePath($path);
        if (file_exists($full)) {
            $backupPath = BACKUP_DIR . "/$backupId/$path";
            if (!is_dir(dirname($backupPath))) @mkdir(dirname($backupPath), 0755, true);
            @copy($full, $backupPath);
        }

        if (!is_dir(dirname($full))) mkdir(dirname($full), 0755, true);
        file_put_contents($full, base64_decode($content));
        $written[] = $path;
    }
    logAction('PUSH ' . count($written));
    respond(['pushed' => $written, 'backup_id' => $backupId]);
}

/**
 * Chunked upload — lets heavy files (multi-MB) be pushed like Git, without
 * tripping PHP's post_max_size/upload_max_filesize. Each request carries a
 * small chunk written at an offset; the final chunk verifies the SHA-1.
 */
function pushChunk()
{
    global $role, $input;
    if ($role === 'read') respond(['error' => 'Read-only access'], 403);

    $path = str_replace(['\\', '../'], ['/', ''], $input['path'] ?? '');
    if ($path === '') respond(['error' => 'Missing path'], 400);
    if (ignored($path, loadIgnore())) respond(['error' => 'Path is ignored by sync rules'], 403);

    $offset = (int)($input['offset'] ?? 0);
    $total  = (int)($input['total'] ?? 0);
    $hash   = (string)($input['hash'] ?? '');
    $data   = (string)($input['data'] ?? '');

    $full = safePath($path);
    $dir = dirname($full);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);

    // First chunk: back up any existing file, then start a fresh partial.
    if ($offset === 0) {
        if (file_exists($full)) {
            $backupId = date('Y-m-d_His_') . bin2hex(random_bytes(2));
            $backupPath = BACKUP_DIR . "/$backupId/$path";
            if (!is_dir(dirname($backupPath))) @mkdir(dirname($backupPath), 0755, true);
            @copy($full, $backupPath);
        }
        $fp = @fopen($full, 'wb');
        if (!$fp) respond(['error' => 'Cannot write file'], 500);
        fclose($fp);
    }

    $raw = base64_decode($data, true);
    if ($raw === false) respond(['error' => 'Invalid chunk data'], 400);

    $fp = @fopen($full, 'cb');
    if (!$fp) respond(['error' => 'Cannot open file for writing'], 500);
    if ($offset > 0 && fseek($fp, $offset) !== 0) {
        fclose($fp);
        respond(['error' => 'Seek failed'], 500);
    }
    $written = fwrite($fp, $raw);
    fclose($fp);

    if ($written === false) respond(['error' => 'Write failed'], 500);

    $received = $offset + $written;
    $complete = $total > 0 && $received >= $total;

    if ($complete && $hash !== '') {
        $actual = sha1_file($full);
        if ($actual !== $hash) {
            @unlink($full); // discard corrupt partial transfer
            respond(['error' => 'Hash mismatch after upload', 'expected' => $hash, 'actual' => $actual], 400);
        }
    }

    logAction('PUSH_CHUNK ' . $path . ' @' . $received . '/' . $total);
    respond(['done' => $complete, 'received' => $received, 'total' => $total]);
}

function pull()
{
    global $input;
    $ignore = loadIgnore();
    $client = $input['files'] ?? [];
    $changed = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(SYNC_ROOT, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if (!$file->isFile()) continue;
        $rel = str_replace([SYNC_ROOT . '/', SYNC_ROOT . '\\'], '', $file->getPathname());
        $rel = str_replace('\\', '/', $rel);
        if (ignored($rel, $ignore)) continue;
        $hash = sha1_file($file->getPathname());
        if (!isset($client[$rel]) || $client[$rel] !== $hash) {
            $changed[$rel] = base64_encode(file_get_contents($file->getPathname()));
        }
    }
    respond(['files' => $changed]);
}

function getFile()
{
    global $input;
    $full = safePath($input['path'] ?? '');
    if (!file_exists($full)) respond(['error' => 'Not found'], 404);
    respond(['content' => base64_encode(file_get_contents($full))]);
}

function execCommand()
{
    global $role, $input;
    if ($role !== 'admin' || !ALLOW_SHELL) respond(['error' => 'Execution denied'], 403);
    chdir(SYNC_ROOT);
    $cmd = $input['command'] ?? '';
    $output = [];
    $return = 0;
    exec($cmd . ' 2>&1', $output, $return);
    respond(['output' => implode("\n", $output), 'exit_code' => $return]);
}

function dbQuery()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $sql = $input['sql'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $stmt = $pdo->query($sql);
        $res = $stmt->fetchAll();
        respond(['results' => $res]);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function toggleMaintenance()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $file = SYNC_ROOT . '/.maintenance';
    $active = $input['enable'] ?? false;
    if ($active) {
        $html = $input['content'] ?? '<h1>Site Under Maintenance</h1><p>We will be back shortly.</p>';
        file_put_contents($file, $html);
    } else {
        if (file_exists($file)) unlink($file);
    }
    respond(['status' => $active ? 'on' : 'off']);
}

function envGet()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $path = SYNC_ROOT . '/.env';
    if (!file_exists($path)) respond(['error' => '.env not found'], 404);
    respond(['content' => file_get_contents($path)]);
}

function envSet()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $path = SYNC_ROOT . '/.env';
    file_put_contents($path, $input['content']);
    respond(['status' => 'success']);
}

function runTask()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $tasks = [
        'laravel_clear' => 'php artisan optimize:clear',
        'composer_dump' => 'composer dump-autoload',
        'npm_build' => 'npm run build',
        'clear_tmp' => 'rm -rf storage/framework/views/*.php'
    ];
    $task = $input['task'] ?? '';
    if (!isset($tasks[$task])) respond(['error' => 'Unknown task'], 400);

    exec($tasks[$task] . ' 2>&1', $output, $return);
    respond(['output' => implode("\n", $output), 'exit_code' => $return]);
}

function setPermissions()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $path = safePath($input['path'] ?? '');
    $mode = $input['mode'] ?? 0644;
    $res = chmod($path, octdec((string)$mode));
    respond(['status' => $res ? 'success' : 'failed']);
}

function handleArchive()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $type = $input['type'] ?? 'zip';
    $target = safePath($input['target'] ?? 'archive.zip');
    $source = safePath($input['source'] ?? '.');

    if ($type === 'zip') {
        $zip = new ZipArchive();
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
            $ignore = loadIgnore();
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source), RecursiveIteratorIterator::LEAVES_ONLY);
            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = str_replace('\\', '/', substr($filePath, strlen($source) + 1));
                    if (ignored($relativePath, $ignore)) continue; // never archive .env etc.
                    $zip->addFile($filePath, $relativePath);
                }
            }
            $zip->close();
            respond(['status' => 'success']);
        }
    } elseif ($type === 'unzip') {
        $zip = new ZipArchive();
        if ($zip->open($target)) {
            $zip->extractTo(dirname($target));
            $zip->close();
            respond(['status' => 'success']);
        }
    }
    respond(['error' => 'Archive action failed'], 500);
}

function handleSnapshot()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $name = $input['name'] ?? 'snapshot_' . date('Ymd_His');
    $snapDir = SYNC_ROOT . '/.hweb-snapshots/' . $name;

    if ($input['op'] === 'create') {
        if (!is_dir($snapDir)) mkdir($snapDir, 0755, true);
        // Simple copy recursion (expensive but works for snapshots)
        $cmd = "cp -r " . SYNC_ROOT . "/* $snapDir/";
        exec($cmd);
        respond(['status' => 'created', 'name' => $name]);
    } else {
        respond(['error' => 'Invalid snapshot op'], 400);
    }
}

function getErrorLog()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $logFiles = ['error_log', 'php_error.log', '../error_log', 'storage/logs/laravel.log'];
    foreach ($logFiles as $f) {
        $path = safePath($f);
        if (file_exists($path)) {
            $output = shell_exec("tail -n 100 " . escapeshellarg($path));
            respond(['content' => $output, 'file' => $f]);
        }
    }
    respond(['error' => 'No log files found'], 404);
}

function deleteFiles()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $files = $input['files'] ?? [];
    $count = 0;
    foreach ($files as $f) {
        $path = safePath($f);
        if (file_exists($path)) {
            if (is_dir($path)) {
                // Warning: recursive delete
                exec("rm -rf " . escapeshellarg($path));
            } else {
                unlink($path);
            }
            $count++;
        }
    }
    respond(['deleted' => $count]);
}

function listTables()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $stmt = $pdo->query("SHOW TABLES");
        respond(['tables' => $stmt->fetchAll(PDO::FETCH_COLUMN)]);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function handleDbRow()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $table = $input['table'] ?? '';
    $op = $input['op'] ?? 'delete'; // delete or update
    $where = $input['where'] ?? []; // ['id' => 1]

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $whereSql = [];
        $vals = [];
        foreach ($where as $k => $v) {
            $whereSql[] = "`$k` = ?";
            $vals[] = $v;
        }
        $whereStr = implode(' AND ', $whereSql);

        if ($op === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM `$table` WHERE $whereStr LIMIT 1");
            $stmt->execute($vals);
        } elseif ($op === 'update') {
            $data = $input['data'] ?? [];
            $setSql = [];
            foreach ($data as $k => $v) {
                $setSql[] = "`$k` = ?";
                $vals[] = $v;
            }
            // Move where values to end of params
            $stmt = $pdo->prepare("UPDATE `$table` SET " . implode(', ', $setSql) . " WHERE $whereStr LIMIT 1");
            $stmt->execute(array_merge(array_values($data), $vals));
        }
        respond(['status' => 'success']);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function getTableSchema()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $table = $input['table'] ?? '';
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $stmt = $pdo->query("DESCRIBE `$table` ");
        respond(['schema' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function importSqlFile()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $file = safePath($input['file'] ?? '');
    if (!file_exists($file)) respond(['error' => 'File not found'], 404);

    try {
        // Use CLI if available for better performance on large files
        $cmd = "mysql -h " . escapeshellarg($host) . " -u " . escapeshellarg($user) . " -p" . escapeshellarg($pass) . " " . escapeshellarg($db) . " < " . escapeshellarg($file);
        exec($cmd, $output, $return);
        if ($return === 0) respond(['status' => 'success']);

        // Fallback to PHP execution (slow, but works for small stuff)
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $sql = file_get_contents($file);
        $pdo->exec($sql);
        respond(['status' => 'success', 'method' => 'pdo']);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function databaseMaintenance()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $table = $input['table'] ?? ''; // Optional, if empty, does all
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $tables = $table ? [$table] : $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $results = [];
        foreach ($tables as $t) {
            $pdo->query("CHECK TABLE `$t` ");
            $pdo->query("OPTIMIZE TABLE `$t` ");
            $results[] = "$t optimized";
        }
        respond(['results' => $results]);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function globalDbSearch()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';
    $term = $input['term'] ?? '';
    if (!$term) respond(['error' => 'Search term required'], 400);

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $matches = [];
        foreach ($tables as $t) {
            $cols = $pdo->query("SHOW COLUMNS FROM `$t`")->fetchAll(PDO::FETCH_ASSOC);
            $where = [];
            foreach ($cols as $c) {
                if (strpos($c['Type'], 'char') !== false || strpos($c['Type'], 'text') !== false) {
                    $where[] = "`{$c['Field']}` LIKE " . $pdo->quote("%$term%");
                }
            }
            if ($where) {
                $sql = "SELECT * FROM `$t` WHERE " . implode(' OR ', $where) . " LIMIT 10";
                $res = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                if ($res) $matches[$t] = $res;
            }
        }
        respond(['matches' => $matches]);
    } catch (Throwable $e) {
        respond(['error' => $e->getMessage()], 500);
    }
}

function findFiles()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $pattern = $input['pattern'] ?? '';
    chdir(SYNC_ROOT);
    $output = shell_exec("find . -name " . escapeshellarg("*$pattern*") . " -maxdepth 4 -not -path '*/.*'");
    respond(['output' => $output]);
}

function pruneSystem()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    $cmds = [
        "find . -name '*.log' -delete",
        "rm -rf storage/framework/sessions/*",
        "rm -rf storage/framework/views/*.php",
        "rm -rf .hweb-backups/*"
    ];
    $results = [];
    foreach ($cmds as $c) {
        exec($c, $out, $ret);
        $results[$c] = $ret === 0 ? 'success' : 'failed';
    }
    respond(['results' => $results]);
}

function getPhpInfo()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);
    ob_start();
    phpinfo(INFO_MODULES | INFO_GENERAL | INFO_VARIABLES);
    $info = ob_get_clean();
    // Strip HTML for terminal/output view
    $info = preg_replace('/<style.*<\/style>/s', '', $info);
    $info = strip_tags($info);
    respond(['content' => $info]);
}

function getSystemMonitor()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);

    $stats = [
        'load' => 'N/A',
        'mem' => 'N/A',
        'uptime' => 'N/A',
        'procs' => []
    ];

    // Load
    if (file_exists('/proc/loadavg')) {
        $stats['load'] = trim(file_get_contents('/proc/loadavg'));
    }

    // Memory
    $out = [];
    exec('free -m', $out);
    if (!empty($out)) $stats['mem'] = implode("\n", $out);

    // Uptime
    $stats['uptime'] = shell_exec('uptime') ?? 'N/A';

    // Procs
    exec('ps aux --sort=-%cpu | head -n 10', $outProc);
    $stats['procs'] = $outProc;

    respond(['stats' => $stats]);
}

function exportDatabase()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);

    $host = $input['host'] ?? 'localhost';
    $user = $input['user'] ?? '';
    $pass = $input['pass'] ?? '';
    $db = $input['db'] ?? '';

    $filename = "db_dump_{$db}_" . date('Ymd_His') . ".sql";
    $path = SYNC_ROOT . "/$filename";

    // Try mysqldump
    $cmd = "mysqldump -h " . escapeshellarg($host) . " -u " . escapeshellarg($user) . " -p" . escapeshellarg($pass) . " " . escapeshellarg($db) . " > " . escapeshellarg($path);
    exec($cmd, $output, $return);

    if ($return === 0 && file_exists($path)) {
        respond(['status' => 'success', 'file' => $filename, 'size' => filesize($path)]);
    } else {
        respond(['error' => 'mysqldump failed', 'output' => $output], 500);
    }
}

function runSecurityAudit()
{
    global $role;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);

    $results = [];

    // 1. Check for sensitive files
    $danger = ['.env', 'config.php', 'wp-config.php', '.git', '.hwebsync.json', 'hweb-sync.php'];
    foreach ($danger as $f) {
        $full = SYNC_ROOT . '/' . $f;
        if (file_exists($full)) {
            $perms = substr(sprintf('%o', fileperms($full)), -4);
            $results[] = [
                'type' => 'Warning',
                'file' => $f,
                'msg' => "Sensitive file exposed. Perimeters: $perms",
                'risk' => ($perms === '0777' || $perms === '0666') ? 'High' : 'Medium'
            ];
        }
    }

    // 2. Check for world-writable directories
    exec("find . -maxdepth 2 -type d -perm 0777", $writable);
    foreach ($writable as $w) {
        $results[] = [
            'type' => 'Risk',
            'file' => $w,
            'msg' => "Directory is world-writable (777)",
            'risk' => 'High'
        ];
    }

    respond(['audit' => $results]);
}

function handleCron()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);

    $op = $input['op'] ?? 'list';
    if ($op === 'list') {
        exec('crontab -l 2>&1', $out, $ret);
        respond(['crontab' => implode("\n", $out), 'raw' => $out]);
    } elseif ($op === 'save') {
        $tmp = tempnam(sys_get_temp_dir(), 'cron');
        file_put_contents($tmp, $input['content'] . PHP_EOL);
        exec("crontab " . escapeshellarg($tmp), $out, $ret);
        unlink($tmp);
        respond(['status' => $ret === 0 ? 'success' : 'failed', 'output' => $out]);
    }
}

function getAdvancedTail()
{
    global $role, $input;
    if ($role !== 'admin') respond(['error' => 'Admin required'], 403);

    $file = safePath($input['file'] ?? '.hwebsync.log');
    $pattern = $input['filter'] ?? '';
    $lines = (int)($input['lines'] ?? 100);

    if (!file_exists($file)) respond(['error' => 'File not found'], 404);

    $cmd = "tail -n $lines " . escapeshellarg($file);
    if ($pattern) {
        $cmd .= " | grep -i " . escapeshellarg($pattern);
    }

    exec($cmd . ' 2>&1', $output);
    respond(['output' => implode("\n", $output), 'file' => basename($file)]);
}