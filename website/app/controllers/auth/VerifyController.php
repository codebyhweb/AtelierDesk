<?php

namespace app\controllers\auth;

use core\Controller;

class VerifyController extends Controller
{
    public string $layout = 'auth';

    public function index()
    {
        if (request()->isPost()) {
            $body = request()->getBody();
            $email = session()->get('verify_email');
            $otp = $body['otp'] ?? '';

            if ($email && \app\services\AuthFlow::verify($email, $otp)) {
                session()->remove('verify_otp');
                session()->remove('verify_email');

                session()->setFlash('success', 'Email verified successfully! Please sign in to continue.');
                return redirect('/auth/signin');
            }
            session()->setFlash('error', 'Invalid or expired verification code.');
        }
        return $this->render('auth/verify', ['title' => 'Verify Account - AtelierDesk']);
    }

    public function resend()
    {
        if (request()->isPost()) {
            $lastResend = session()->get('last_resend_time') ?? 0;
            $now = time();
            if ($now - $lastResend < 60) {
                $wait = 60 - ($now - $lastResend);
                session()->setFlash('error', "Please wait $wait seconds before requesting another code.");
                return redirect('/auth/verify');
            }

            $email = session()->get('verify_email');
            if (!$email) return redirect('/auth/signin');

            \app\services\AuthFlow::resend($email);
            session()->set('last_resend_time', $now);

            session()->setFlash('success', 'A new verification code has been sent.');
            return redirect('/auth/verify');
        }
        return redirect('/auth/signin');
    }
}
