<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\RegistrationModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $regModel   = new RegistrationModel();
        $userId     = (int) session()->get('user_id');
        $keyword    = $this->request->getGet('q');
        $status     = $this->request->getGet('status') ?? 'scheduled';

        $events = $eventModel->getEventsWithCategory($keyword, 5, 1, $status);

        if ($eventModel->pager) {
            $qs = array_filter(
                ['q' => $keyword, 'status' => $status],
                static fn($v) => $v !== null && $v !== ''
            );
            $eventModel->pager->setPath(
                site_url('user/dashboard') . ($qs ? ('?' . http_build_query($qs)) : '')
            );
        }

        $eventIds = array_values(
            array_map(static fn($e) => (int) $e['event_id'], $events ?? [])
        );

        return view('user/dashboard', [
            'username'                => session()->get('username'),
            'email'                   => session()->get('email'),
            'role'                    => session()->get('role'),
            'user_id'                 => $userId,
            'q'                       => $keyword,
            'status'                  => $status,
            'upcomingEventCount'      => $eventModel->where('status', 'scheduled')->countAllResults(),
            'myRegistrationCount'     => $regModel->where('user_id', $userId)->countAllResults(),
            'events'                  => $events,
            'pager'                   => $eventModel->pager,
            'countsByEventId'         => $regModel->getRegistrationCountsByEventIds($eventIds),
            'registeredEventIdLookup' => $regModel->getUserRegisteredEventIdLookup($userId, $eventIds),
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