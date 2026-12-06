<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['survey_admin_id'])) {
    header('Location: /survey/manage/dashboard');
    exit;
}

header('Location: /survey/manage/login');
exit;
