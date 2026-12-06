<?php

namespace app\controllers\auth;

use core\Controller;

class SigninController extends Controller
{
    public string $layout = 'auth';

    public function index()
    {
        if (request()->isPost()) {
            $body = request()->getBody();
            $user = app()->db->table('users')->where('email', $body['email'])->first();
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

            if ($user && password_verify($body['password'], $user['password'])) {
                if ($user['status'] == 0) {
                    session()->set('verify_email', $user['email']);
                    session()->setFlash('error', 'Please verify your email address first.');
                    return redirect('/auth/verify');
                }

                // Record Login History
                app()->db->table('login_history')->insert([
                    'user_id' => $user['id'],
                    'ip_address' => $ip,
                    'user_agent' => $ua,
                    'status' => 'success'
                ]);

                app()->login((object)$user);
                session()->setFlash('success', 'Welcome back to AtelierDesk!');
                return redirect('/app/dashboard');
            }
            
            if ($user) {
                // Record Failed Login
                app()->db->table('login_history')->insert([
                    'user_id' => $user['id'],
                    'ip_address' => $ip,
                    'user_agent' => $ua,
                    'status' => 'failed'
                ]);
            }

            session()->setFlash('error', 'Invalid email or password.');
        }
        return $this->render('auth/signin', ['title' => 'Sign In - AtelierDesk']);
    }
}
