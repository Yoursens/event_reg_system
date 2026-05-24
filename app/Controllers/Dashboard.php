<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('user/dashboard', [
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
            'user_id'  => session()->get('user_id'),
        ]);
    }

    public function profile()
    {
        return view('user/profile', [
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
            'user_id'  => session()->get('user_id'),
        ]);
    }

    public function events()
    {
        return view('user/events/index', [
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
        ]);
    }

    public function registrations()
    {
        return view('user/registrations/index', [
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
            'user_id'  => session()->get('user_id'),
        ]);
    }

    public function apiExplorer()
    {
        return view('user/api-explorer', [
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
            'user_id'  => session()->get('user_id'),
        ]);
    }
}