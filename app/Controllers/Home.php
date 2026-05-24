<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(
                session()->get('role') === 'admin'
                    ? '/admin/dashboard'
                    : '/dashboard'
            );
        }

        return view('landing');  // ← your existing landing page view
    }
}