<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\RegistrationModel;

class Registrations extends BaseController
{
    public function register($eventId)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login')->with('error', 'Please login first.');
        }

        $eventModel = new EventModel();
        $regModel   = new RegistrationModel();
        $userId     = (int) session()->get('user_id');

        $event = $eventModel->find($eventId);
        if (!$event) {
            return redirect()->back()->with('error', 'Event not found.');
        }

        $existing = $regModel->where('user_id', $userId)
                              ->where('event_id', $eventId)
                              ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'You are already registered for this event.');
        }

        $count = $regModel->where('event_id', $eventId)->countAllResults();
        if ($count >= (int) $event['capacity']) {
            return redirect()->back()->with('error', 'Event is already full.');
        }

        $regModel->insert([
            'user_id'           => $userId,
            'event_id'          => $eventId,
            'registration_date' => date('Y-m-d H:i:s'),
            'status'            => 'confirmed',
        ]);

        try {
            $notifier = new \App\Libraries\NotificationService();
            $user     = (new \App\Models\UserModel())->find($userId);
            $notifier->sendRegistrationEmail($user['email'], $event['title']);
        } catch (\Throwable $e) {
            log_message('error', 'Email notification failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Successfully registered! A confirmation email has been sent.');
    }

    public function index()
    {
        $regModel = new RegistrationModel();
        $userId   = session()->get('user_id');

        return view('user/registrations/index', [
            'username'      => session()->get('username'),
            'email'         => session()->get('email'),
            'role'          => session()->get('role'),
            'user_id'       => $userId,
            'registrations' => $regModel->getRegistrationsByUser($userId),
        ]);
    }

    public function show($id)
    {
        $regModel     = new RegistrationModel();
        $registration = $regModel->find($id);

        if (!$registration) {
            return redirect()->back()->with('error', 'Registration not found.');
        }

        return view('user/registrations/show', ['registration' => $registration]);
    }

    public function cancel($id)
    {
        $regModel     = new RegistrationModel();
        $registration = $regModel->find($id);

        if (!$registration) {
            return redirect()->back()->with('error', 'Registration not found.');
        }

        if ((int) $registration['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $regModel->delete($id);

        return redirect()->back()->with('success', 'Registration cancelled.');
    }
}