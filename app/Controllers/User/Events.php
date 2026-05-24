<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\RegistrationModel;

class Events extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $regModel   = new RegistrationModel();
        $keyword    = $this->request->getGet('q');
        $status     = $this->request->getGet('status') ?? 'scheduled';
        $events     = $eventModel->getEventsWithCategory($keyword, 10, 1, $status);

        if ($eventModel->pager) {
            $qs = array_filter(
                ['q' => $keyword, 'status' => $status],
                static fn($v) => $v !== null && $v !== ''
            );
            $eventModel->pager->setPath(
                site_url('user/events') . ($qs ? ('?' . http_build_query($qs)) : '')
            );
        }

        $eventIds = array_values(
            array_map(static fn($e) => (int) $e['event_id'], $events ?? [])
        );
        $userId = (int) session()->get('user_id');

        return view('user/events/index', [
            'username'                => session()->get('username'),
            'email'                   => session()->get('email'),
            'role'                    => session()->get('role'),
            'events'                  => $events,
            'pager'                   => $eventModel->pager,
            'q'                       => $keyword,
            'status'                  => $status,
            'countsByEventId'         => $regModel->getRegistrationCountsByEventIds($eventIds),
            'registeredEventIdLookup' => $regModel->getUserRegisteredEventIdLookup($userId, $eventIds),
        ]);
    }
}