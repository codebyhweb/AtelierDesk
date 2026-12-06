<?php

declare(strict_types=1);

require_once __DIR__ . '/../db_helper.php';

use Survey\DBHelper;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['survey_admin_id'])) {
    header('Location: /survey/manage/login.php');
    exit;
}

$responses = DBHelper::getAllResponses();

$filename = "atelierdesk_survey_responses_" . date('Y-m-d_H-i') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// CSV Headers
fputcsv($output, [
    'ID', 'UUID', 'Business Name', 'Country', 'Staff Count', 'Business Type',
    'Current Workflow', 'Biggest Challenge', 'Time Consuming Task', 'Lost Measurements?',
    'Forgotten Deliveries?', 'Payment Methods', 'Feature Ratings', 'Most Exciting Feature',
    'Unnecessary Feature', 'Missing Feature', 'Ease of Use', 'Confusing Screen',
    'Difficult Elements', 'Willingness to Use', 'Reasons If No', 'Switch Incentive',
    'Reasonable Monthly Price', 'Price Worth It', 'Early Access', 'Email', 'Phone',
    'Interview Consent', 'IP Address', 'Created At'
]);

foreach ($responses as $row) {
    fputcsv($output, [
        $row['id'],
        $row['uuid'],
        $row['business_name'],
        $row['country'],
        $row['staff_count'],
        $row['business_type'],
        $row['current_workflow'],
        $row['biggest_challenge'],
        $row['time_consuming_task'],
        $row['lost_measurements'],
        $row['forgotten_delivery_dates'],
        $row['payment_methods'],
        $row['feature_ratings'],
        $row['most_exciting_feature'],
        $row['unnecessary_feature'],
        $row['missing_feature'],
        $row['ease_of_use'],
        $row['confusing_screen'],
        $row['difficult_to_understand'],
        $row['willingness_to_use'],
        $row['reasons_if_no'],
        $row['convince_to_switch'],
        $row['reasonable_price'],
        $row['price_worth_it'],
        $row['early_access'],
        $row['email'],
        $row['phone'],
        $row['interview_consent'],
        $row['ip_address'],
        $row['created_at']
    ]);
}

fclose($output);
exit;
