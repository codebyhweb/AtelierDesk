<?php

namespace app\controllers\auth;

use core\Controller;

class LogoutController extends Controller
{
    public function index()
    {
        app()->logout();
        session()->setFlash('success', 'You have been logged out.');
        return redirect('/auth/signin');
    }
}
