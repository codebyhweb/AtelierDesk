<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

$root = __DIR__;

if (file_exists($root . '/vendor/autoload.php')) {
    require_once $root . '/vendor/autoload.php';
}

require_once $root . '/core/utils.php';

spl_autoload_register(function ($class) use ($root) {
    if (class_exists($class, false)) return;
    $file = $root . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) require_once $file;
});

(new \core\DotEnv($root . '/.env'))->load();

$config = require $root . '/config.php';
$app = new \core\Application($root, $config);

$app->db->applyMigrations();
