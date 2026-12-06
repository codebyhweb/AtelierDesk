<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

unset($_SESSION['survey_admin_id'], $_SESSION['survey_admin_username'], $_SESSION['survey_admin_email']);
session_destroy();

header('Location: /survey/manage/login');
exit;
