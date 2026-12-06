<?php

namespace app\controllers\auth;

use core\Controller;

class SignupController extends Controller
{
    public string $layout = 'auth';

    private function generateUuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }

    public function index()
    {
        if (request()->isPost()) {
            $body = request()->getBody();
            $nameParts = explode(' ', $body['name'] ?? '');
            
            $existingUser = app()->db->table('users')->where('email', $body['email'])->first();
            if ($existingUser) {
                session()->setFlash('error', 'An account with this email already exists.');
                return redirect('/auth/signup');
            }

            $referralCode = strtoupper(substr(md5(uniqid()), 0, 8));
            $referredBy = null;
            if (!empty($body['ref'])) {
                $referrer = app()->db->table('users')->where('referral_code', $body['ref'])->first();
                if ($referrer) {
                    $referredBy = $referrer['id'];
                }
            }

            // Create a PENDING user with a DB-backed verification code.
            [$user, $code] = \app\services\AuthFlow::createPendingUser([
                'email' => $body['email'],
                'phone' => $body['phone'] ?? '',
                'username' => strtolower($nameParts[0] ?? 'user') . rand(100, 999),
                'password' => password_hash($body['password'], PASSWORD_DEFAULT),
                'first_name' => $nameParts[0] ?? '',
                'last_name' => $nameParts[1] ?? '',
                'referred_by' => $referredBy,
            ]);

            // Create Studio
            app()->db->table('studios')->insert([
                'uuid' => \app\services\AuthFlow::uuid(),
                'user_id' => $user['id'],
                'name' => $body['studio'] ?? 'My Studio'
            ]);

            // Remember which account is being verified (web flow)
            session()->set('verify_email', $body['email']);

            \app\services\AuthFlow::sendVerificationEmail($user);

            session()->setFlash('success', 'Account created! Please check your email for the verification code.');
            return redirect('/auth/verify');
        }
        $ref = request()->getBody()['ref'] ?? '';
        return $this->render('auth/signup', ['title' => 'Sign Up - AtelierDesk', 'ref' => $ref]);
    }
}
