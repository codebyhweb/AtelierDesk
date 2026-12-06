<?php
namespace app\controllers\app;

use core\Request;

class SettingsController extends AppBaseController
{
    public function index()
    {
        $this->requireAuth();
        $this->requirePermission('settings');
        
        $studio = $this->getStudioData();
        
        // Decode notification prefs
        $studio['notification_prefs'] = json_decode($studio['notification_prefs'] ?? '{}', true);

        return $this->render('app/settings/index', [
            'title' => 'Settings - AtelierDesk',
            'studio' => $studio,
            'tab' => $_GET['tab'] ?? 'business'
        ]);
    }

    public function updateBusiness(Request $request)
    {
        $this->requireAuth();
        $this->requirePermission('settings');
        $studio = $this->getStudioData();
        $db = app()->db;
        $body = $request->getBody();

        $name = $body['name'] ?? $studio['name'];
        $email = $body['email'] ?? $studio['email'];
        $phone = $body['phone'] ?? $studio['phone'];
        $address = $body['address'] ?? $studio['address'];
        $currency = $body['currency'] ?? $studio['currency'];
        $measurement_system = $body['measurement_system'] ?? $studio['measurement_system'];
        $working_days = $body['working_days'] ?? $studio['working_days'];
        $working_hours = $body['working_hours'] ?? $studio['working_hours'];

        // Handle logo upload
        $logo_path = $studio['logo_path'];
        if (isset($_FILES['logo'])) {
            $logo_path = $this->storePrivateImageUpload($_FILES['logo']) ?? $logo_path;
        }

        $db->pdo->exec("UPDATE studios SET 
            name = ".$db->pdo->quote($name).", 
            email = ".$db->pdo->quote($email).", 
            phone = ".$db->pdo->quote($phone).", 
            address = ".$db->pdo->quote($address).", 
            currency = ".$db->pdo->quote($currency).", 
            measurement_system = ".$db->pdo->quote($measurement_system).", 
            working_days = ".$db->pdo->quote($working_days).", 
            working_hours = ".$db->pdo->quote($working_hours).", 
            logo_path = ".$db->pdo->quote($logo_path)."
            WHERE id = {$studio['id']}
        ");

        $this->logActivity('Updated Business Settings', 'Updated core business profile details.');

        session()->setFlash('success', 'Business settings updated successfully.');
        header('Location: /app/settings?tab=business');
        exit;
    }

    public function logo(): void
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $logoPath = (string)($studio['logo_path'] ?? '');

        if ($logoPath === '') {
            http_response_code(404);
            exit;
        }

        $this->streamPrivateUpload($logoPath, 'logos');
    }

    public function updateNotifications(Request $request)
    {
        $this->requireAuth();
        $this->requirePermission('settings');
        $studio = $this->getStudioData();
        $db = app()->db;
        $body = $request->getBody();

        $prefs = [
            'email_on_order' => isset($body['email_on_order']),
            'email_on_payment' => isset($body['email_on_payment']),
            'sms_on_delivery' => isset($body['sms_on_delivery']),
            'alert_low_stock' => isset($body['alert_low_stock'])
        ];

        $prefsJson = json_encode($prefs);

        $db->pdo->exec("UPDATE studios SET notification_prefs = ".$db->pdo->quote($prefsJson)." WHERE id = {$studio['id']}");

        $this->logActivity('Updated Notification Preferences', 'Changed automated alert settings.');

        session()->setFlash('success', 'Notification preferences saved.');
        header('Location: /app/settings?tab=notifications');
        exit;
    }

    public function submitTicket(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $body = $request->getBody();

        if (!empty($body['subject']) && !empty($body['message'])) {
            $db->table('support_tickets')->insert([
                'studio_id' => $studio['id'],
                'subject' => $body['subject'],
                'message' => $body['message'],
                'status' => 'open'
            ]);
            $this->logActivity('Created Support Ticket', 'Submitted a new support request to admins.');
            session()->setFlash('success', 'Your support ticket has been submitted. We will contact you soon.');
        }

        header('Location: /app/settings?tab=support');
        exit;
    }
}
