<?php
namespace app\controllers\app;

class SetupController extends AppBaseController
{
    public function index()
    {
        // Check if guest
        if (\core\Application::isGuest()) {
            return redirect('/auth/signin');
        }
        
        $studio = $this->getStudioData();
        
        if ($studio['setup_completed'] == 1) {
            return redirect('/app/dashboard');
        }

        if (request()->isPost()) {
            $body = request()->getBody();
            
            $logoPath = $studio['logo_path'] ?? null;
            if (isset($_FILES['logo'])) {
                $logoPath = $this->storePrivateImageUpload($_FILES['logo']) ?? $logoPath;
            }

            app()->db->table('studios')->where('id', $studio['id'])->update([
                'name' => $body['name'] ?? $studio['name'],
                'logo_path' => $logoPath,
                'phone' => $body['phone'] ?? '',
                'whatsapp' => $body['whatsapp'] ?? ($studio['whatsapp'] ?? ''),
                'email' => $body['email'] ?? ($studio['email'] ?? ''),
                'address' => $body['address'] ?? '',
                'country' => $body['country'] ?? '',
                'state' => $body['state'] ?? '',
                'currency' => $body['currency'] ?? '',
                'timezone' => $body['timezone'] ?? ($studio['timezone'] ?? 'Africa/Lagos'),
                'business_type' => json_encode(!empty($body['business_type']) ? $body['business_type'] : ['Fashion Designer']),
                'measurement_system' => $body['measurement_system'] ?? ($studio['measurement_system'] ?? 'Inches'),
                'working_days' => $body['working_days'] ?? ($studio['working_days'] ?? 'Monday-Saturday'),
                'default_delivery_period' => $body['default_delivery_period'] ?? ($studio['default_delivery_period'] ?? '1 Week'),
                'working_hours' => $body['working_hours'] ?? ($studio['working_hours'] ?? '9:00 AM - 6:00 PM'),
                'reminder_schedule' => $body['reminder_schedule'] ?? ($studio['reminder_schedule'] ?? '3 days before due'),
                'setup_completed' => 1
            ]);
            
            // Send Welcome Email
            $user = app()->user;
            $welcomeContent = \core\EmailTemplate::loadView('welcome', [
                'name' => $user->first_name,
                'business_name' => $body['name'] ?? $studio['name']
            ]);
            mailer()->sendBranded($user->email, 'Welcome to AtelierDesk 🎉', 'Welcome aboard 🎉', $welcomeContent, 'Go to Dashboard', env('APP_URL', 'https://atelierdesk.hwebtechnologies.com') . '/app/dashboard');
            
            session()->setFlash('success', 'Business setup completed successfully!');
            return redirect('/app/dashboard');
        }

        $this->layout = 'auth'; 
        return $this->render('app/setup', [
            'title' => 'Business Setup - AtelierDesk',
            'studio' => $studio,
            'countries' => app()->db->table('countries')->orderBy('name', 'ASC')->get(),
            'states' => app()->db->table('states')->orderBy('name', 'ASC')->get()
        ]);
    }
}
