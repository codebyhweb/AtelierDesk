<?php

declare(strict_types=1);

require_once __DIR__ . '/db_helper.php';

use Survey\DBHelper;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index');
    exit;
}

try {
    $data = $_POST;

    // Handle JSON payload if sent via fetch
    $inputJSON = file_get_contents('php://input');
    if (!empty($inputJSON)) {
        $jsonParsed = json_decode($inputJSON, true);
        if (is_array($jsonParsed)) {
            $data = array_merge($data, $jsonParsed);
        }
    }

    $uuid = DBHelper::saveResponse($data);

    // If AJAX request
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you! Your survey responses have been submitted successfully.',
            'redirect' => 'thanks',
            'uuid' => $uuid
        ]);
        exit;
    }

    // Standard POST redirect
    header('Location: thanks');
    exit;

} catch (\Throwable $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'An error occurred while saving your response: ' . $e->getMessage()
        ]);
        exit;
    }

    echo "Error saving response: " . htmlspecialchars($e->getMessage());
    exit;
}
