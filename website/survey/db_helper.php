<?php

declare(strict_types=1);

namespace Survey;

use PDO;
use Throwable;

class DBHelper
{
    private static ?PDO $pdo = null;
    private static string $dbPath = __DIR__ . '/db/survey.sqlite';

    public static function getPDO(): PDO
    {
        if (self::$pdo === null) {
            $dir = dirname(self::$dbPath);
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }

            self::$pdo = new PDO("sqlite:" . self::$dbPath);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::initDatabase();
        }
        return self::$pdo;
    }

    private static function initDatabase(): void
    {
        $pdo = self::$pdo;

        // Responses Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS survey_responses (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                uuid TEXT UNIQUE,
                business_name TEXT,
                country TEXT,
                staff_count TEXT,
                business_type TEXT,
                current_workflow TEXT,
                biggest_challenge TEXT,
                time_consuming_task TEXT,
                lost_measurements TEXT,
                forgotten_delivery_dates TEXT,
                payment_methods TEXT,
                feature_ratings TEXT,
                most_exciting_feature TEXT,
                unnecessary_feature TEXT,
                missing_feature TEXT,
                ease_of_use TEXT,
                confusing_screen TEXT,
                difficult_to_understand TEXT,
                willingness_to_use TEXT,
                reasons_if_no TEXT,
                convince_to_switch TEXT,
                reasonable_price TEXT,
                price_worth_it TEXT,
                early_access TEXT,
                email TEXT,
                phone TEXT,
                interview_consent TEXT,
                ip_address TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Admins Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS survey_admins (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE,
                email TEXT UNIQUE,
                password_hash TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Seed default admin if empty
        $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM survey_admins");
        $count = (int) ($stmt->fetch()['cnt'] ?? 0);
        if ($count === 0) {
            $hash = password_hash('123456789', PASSWORD_BCRYPT);
            $seed = $pdo->prepare("INSERT INTO survey_admins (username, email, password_hash) VALUES (?, ?, ?)");
            $seed->execute(['admin', 'atelierdesk@hwebtechnologies.com', $hash]);
        }
    }

    public static function saveResponse(array $data): string
    {
        $pdo = self::getPDO();
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fc0) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $sql = "INSERT INTO survey_responses (
            uuid, business_name, country, staff_count, business_type,
            current_workflow, biggest_challenge, time_consuming_task, lost_measurements,
            forgotten_delivery_dates, payment_methods, feature_ratings, most_exciting_feature,
            unnecessary_feature, missing_feature, ease_of_use, confusing_screen,
            difficult_to_understand, willingness_to_use, reasons_if_no, convince_to_switch,
            reasonable_price, price_worth_it, early_access, email, phone,
            interview_consent, ip_address, created_at
        ) VALUES (
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, CURRENT_TIMESTAMP
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $uuid,
            $data['business_name'] ?? null,
            $data['country'] ?? null,
            $data['staff_count'] ?? null,
            $data['business_type'] ?? null,
            is_array($data['current_workflow'] ?? null) ? json_encode($data['current_workflow']) : ($data['current_workflow'] ?? null),
            $data['biggest_challenge'] ?? null,
            $data['time_consuming_task'] ?? null,
            $data['lost_measurements'] ?? null,
            $data['forgotten_delivery_dates'] ?? null,
            is_array($data['payment_methods'] ?? null) ? json_encode($data['payment_methods']) : ($data['payment_methods'] ?? null),
            is_array($data['feature_ratings'] ?? null) ? json_encode($data['feature_ratings']) : ($data['feature_ratings'] ?? null),
            $data['most_exciting_feature'] ?? null,
            $data['unnecessary_feature'] ?? null,
            $data['missing_feature'] ?? null,
            $data['ease_of_use'] ?? null,
            $data['confusing_screen'] ?? null,
            $data['difficult_to_understand'] ?? null,
            $data['willingness_to_use'] ?? null,
            $data['reasons_if_no'] ?? null,
            $data['convince_to_switch'] ?? null,
            $data['reasonable_price'] ?? null,
            $data['price_worth_it'] ?? null,
            $data['early_access'] ?? 'No',
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['interview_consent'] ?? 'No',
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);

        return $uuid;
    }

    public static function getAllResponses(string $search = '', string $filterWillingness = ''): array
    {
        $pdo = self::getPDO();
        $sql = "SELECT * FROM survey_responses WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (business_name LIKE ? OR email LIKE ? OR country LIKE ? OR business_type LIKE ?)";
            $term = "%$search%";
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if (!empty($filterWillingness)) {
            $sql .= " AND willingness_to_use = ?";
            $params[] = $filterWillingness;
        }

        $sql .= " ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getResponseById(int $id): ?array
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM survey_responses WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function deleteResponse(int $id): bool
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare("DELETE FROM survey_responses WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function getAnalytics(): array
    {
        $pdo = self::getPDO();

        $total = (int) ($pdo->query("SELECT COUNT(*) as total FROM survey_responses")->fetch()['total'] ?? 0);
        $earlyAccessCount = (int) ($pdo->query("SELECT COUNT(*) as cnt FROM survey_responses WHERE early_access = 'Yes'")->fetch()['cnt'] ?? 0);
        $interviewCount = (int) ($pdo->query("SELECT COUNT(*) as cnt FROM survey_responses WHERE interview_consent = 'Yes'")->fetch()['cnt'] ?? 0);
        $lostMeasurementsCount = (int) ($pdo->query("SELECT COUNT(*) as cnt FROM survey_responses WHERE lost_measurements = 'Yes'")->fetch()['cnt'] ?? 0);
        $forgottenDatesCount = (int) ($pdo->query("SELECT COUNT(*) as cnt FROM survey_responses WHERE forgotten_delivery_dates = 'Yes'")->fetch()['cnt'] ?? 0);

        // Business types breakdown
        $bizTypes = $pdo->query("SELECT business_type, COUNT(*) as count FROM survey_responses WHERE business_type IS NOT NULL AND business_type != '' GROUP BY business_type ORDER BY count DESC")->fetchAll();

        // Staff count breakdown
        $staffCounts = $pdo->query("SELECT staff_count, COUNT(*) as count FROM survey_responses WHERE staff_count IS NOT NULL AND staff_count != '' GROUP BY staff_count ORDER BY count DESC")->fetchAll();

        // Willingness to use
        $willingness = $pdo->query("SELECT willingness_to_use, COUNT(*) as count FROM survey_responses WHERE willingness_to_use IS NOT NULL AND willingness_to_use != '' GROUP BY willingness_to_use ORDER BY count DESC")->fetchAll();

        // Reasonable price breakdown
        $prices = $pdo->query("SELECT reasonable_price, COUNT(*) as count FROM survey_responses WHERE reasonable_price IS NOT NULL AND reasonable_price != '' GROUP BY reasonable_price ORDER BY count DESC")->fetchAll();

        // Feature rating averages
        $responses = $pdo->query("SELECT feature_ratings FROM survey_responses WHERE feature_ratings IS NOT NULL AND feature_ratings != ''")->fetchAll();
        $featureSums = [
            'Measurement storage' => 0,
            'Order tracking' => 0,
            'Customer portal' => 0,
            'Staff management' => 0,
            'Payment tracking' => 0
        ];
        $featureCounts = [
            'Measurement storage' => 0,
            'Order tracking' => 0,
            'Customer portal' => 0,
            'Staff management' => 0,
            'Payment tracking' => 0
        ];

        foreach ($responses as $r) {
            $ratings = json_decode($r['feature_ratings'] ?? '[]', true);
            if (is_array($ratings)) {
                foreach ($ratings as $key => $val) {
                    if (isset($featureSums[$key]) && is_numeric($val)) {
                        $featureSums[$key] += (int) $val;
                        $featureCounts[$key]++;
                    }
                }
            }
        }

        $featureAverages = [];
        foreach ($featureSums as $key => $sum) {
            $count = $featureCounts[$key];
            $featureAverages[$key] = $count > 0 ? round($sum / $count, 2) : 0;
        }

        return [
            'total' => $total,
            'early_access_count' => $earlyAccessCount,
            'interview_count' => $interviewCount,
            'lost_measurements_count' => $lostMeasurementsCount,
            'forgotten_dates_count' => $forgottenDatesCount,
            'business_types' => $bizTypes,
            'staff_counts' => $staffCounts,
            'willingness' => $willingness,
            'prices' => $prices,
            'feature_averages' => $featureAverages
        ];
    }

    public static function authenticateAdmin(string $username, string $password): ?array
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM survey_admins WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            return $admin;
        }
        return null;
    }

    public static function updateAdminPassword(int $adminId, string $newPassword): bool
    {
        $pdo = self::getPDO();
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE survey_admins SET password_hash = ? WHERE id = ?");
        return $stmt->execute([$hash, $adminId]);
    }
}
