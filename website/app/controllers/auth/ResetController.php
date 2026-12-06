<?php

namespace app\controllers\auth;

use core\Controller;

class ResetController extends Controller
{
    public string $layout = 'auth';

    public function forget()
    {
        if (request()->isPost()) {
            $body = request()->getBody();
            $user = app()->db->table('users')->where('email', $body['email'])->first();
            if ($user) {
                $otp = strtoupper(substr(md5((string)rand()), 0, 7));
                session()->set('reset_otp', $otp);
                session()->set('reset_email', $user['email']);
                
                $emailContent = \core\EmailTemplate::loadView('reset', [
                    'name' => $user['first_name'],
                    'otp' => $otp
                ]);
                mailer()->sendBranded($user['email'], 'Reset your AtelierDesk password', 'Reset your password', $emailContent);
            }
            
            // Set consistent response to prevent email enumeration
            session()->setFlash('success', 'If an account matches that email address, a recovery code has been sent.');
            return redirect('/auth/reset');
        }
        return $this->render('auth/forget', ['title' => 'Forgot Password - AtelierDesk']);
    }

    public function reset()
    {
        if (request()->isPost()) {
            $body = request()->getBody();
            if ($body['otp'] === session()->get('reset_otp')) {
                $email = session()->get('reset_email');
                $user = app()->db->table('users')->where('email', $email)->first();
                if ($user) {
                    app()->db->table('users')->where('id', $user['id'])->update([
                        'password' => password_hash($body['password'], PASSWORD_DEFAULT)
                    ]);
                    session()->remove('reset_otp');
                    session()->remove('reset_email');
                    session()->setFlash('success', 'Password updated successfully. Please sign in.');
                    return redirect('/auth/signin');
                }
            }
            session()->setFlash('error', 'Invalid or expired recovery code.');
        }
        return $this->render('auth/reset', ['title' => 'Reset Password - AtelierDesk']);
    }

    public function resend()
    {
        if (request()->isPost()) {
            $lastResend = session()->get('last_resend_time') ?? 0;
            $now = time();
            if ($now - $lastResend < 60) {
                $wait = 60 - ($now - $lastResend);
                session()->setFlash('error', "Please wait $wait seconds before requesting another code.");
                return redirect('/auth/reset');
            }
            
            $email = session()->get('reset_email');
            if (!$email) return redirect('/auth/forget');
            
            $user = app()->db->table('users')->where('email', $email)->first();

            $otp = strtoupper(substr(md5((string)rand()), 0, 7));
            session()->set('reset_otp', $otp);
            session()->set('last_resend_time', $now);
            
            $emailContent = \core\EmailTemplate::loadView('reset', [
                'name' => $user['first_name'] ?? '',
                'otp' => $otp
            ]);
            mailer()->sendBranded($email, 'Reset your AtelierDesk password', 'Reset your password', $emailContent);
            
            session()->setFlash('success', 'A new recovery code has been sent.');
            return redirect('/auth/reset');
        }
        return redirect('/auth/signin');
    }
}
