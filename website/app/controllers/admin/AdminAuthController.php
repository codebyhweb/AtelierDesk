<?php
namespace app\controllers\admin;

use core\Controller;
use core\Request;
use core\Application;

class AdminAuthController extends Controller
{
    public string $layout = 'auth';

    public function login()
    {
        return $this->render('admin/login', [
            'title' => 'SuperAdmin Login - AtelierDesk'
        ]);
    }

    public function loginPost(Request $request)
    {
        $body = $request->getBody();
        $db = app()->db;

        $email = $body['email'] ?? '';
        $password = $body['password'] ?? '';

        $admin = $db->table('admins')->where('email', $email)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            session()->set('admin_id', $admin['id']);
            redirect('/manage/dashboard');
            exit;
        }

        session()->setFlash('error', 'Invalid admin credentials.');
        redirect('/manage/login');
        exit;
    }

    public function logout()
    {
        session()->remove('admin_id');
        redirect('/manage/login');
        exit;
    }
}
