<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // ─────────────────────────────────────────────
        // CHECK ADMIN SESSION
        // ─────────────────────────────────────────────
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/auth/login');
        }

        $db = \Config\Database::connect();

        // ─────────────────────────────────────────────
        // TOTAL COUNTS
        // ─────────────────────────────────────────────
        $total_events = $db->table('events')->countAllResults();

        $total_users = $db->table('users')
            ->where('role', 'user')
            ->countAllResults();

        $total_registrations = $db->table('registrations')
            ->countAllResults();

        $total_categories = $db->table('categories')
            ->countAllResults();

        // ─────────────────────────────────────────────
        // REGISTRATION STATUS COUNTS
        // ─────────────────────────────────────────────
        $pending_registrations = $db->table('registrations')
            ->where('status', 'pending')
            ->countAllResults();

        $confirmed_registrations = $db->table('registrations')
            ->where('status', 'confirmed')
            ->countAllResults();

        $cancelled_registrations = $db->table('registrations')
            ->where('status', 'cancelled')
            ->countAllResults();

        // ─────────────────────────────────────────────
        // RECENT REGISTRATIONS
        // FIXED: registration_date → registered_at
        // ─────────────────────────────────────────────
        $recent_registrations = $db->table('registrations r')
            ->select('
                r.*,
                u.username,
                u.email,
                u.full_name,
                e.title AS event_title
            ')
            ->join('users u', 'u.user_id = r.user_id', 'left')
            ->join('events e', 'e.event_id = r.event_id', 'left')
            ->orderBy('r.registered_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // ─────────────────────────────────────────────
        // RECENT EVENTS
        // FIXED: category_name → name
        // ─────────────────────────────────────────────
        $recent_events = $db->table('events e')
            ->select('
                e.*,
                c.name AS category_name
            ')
            ->join('categories c', 'c.category_id = e.category_id', 'left')
            ->orderBy('e.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // ─────────────────────────────────────────────
        // RECENT USERS
        // ─────────────────────────────────────────────
        $recent_users = $db->table('users')
            ->where('role', 'user')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // ─────────────────────────────────────────────
        // UPCOMING EVENTS
        // ─────────────────────────────────────────────
        $upcoming_events = $db->table('events')
            ->where('event_date >=', date('Y-m-d'))
            ->where('status', 'scheduled')
            ->orderBy('event_date', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // ─────────────────────────────────────────────
        // DASHBOARD DATA
        // ─────────────────────────────────────────────
        $data = [

            // SESSION DATA
            'username' => session()->get('username'),
            'email'    => session()->get('email'),
            'role'     => session()->get('role'),
            'user_id'  => session()->get('user_id'),

            // TOTALS
            'total_events'         => $total_events,
            'total_users'          => $total_users,
            'total_registrations'  => $total_registrations,
            'total_categories'     => $total_categories,

            // STATUS COUNTS
            'pending_registrations'   => $pending_registrations,
            'confirmed_registrations' => $confirmed_registrations,
            'cancelled_registrations' => $cancelled_registrations,

            // TABLE DATA
            'recent_registrations' => $recent_registrations,
            'recent_events'        => $recent_events,
            'recent_users'         => $recent_users,
            'upcoming_events'      => $upcoming_events,
        ];

        return view('admin/dashboard', $data);
    }
}