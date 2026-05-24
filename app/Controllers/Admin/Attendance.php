<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\EventModel;
use App\Models\RegistrationModel;

class Attendance extends BaseController
{
    public function list($eventId)
    {
        $eventModel = new EventModel();
        $registrationModel = new RegistrationModel();

        $event = $eventModel->find($eventId);

        if (!$event) {
            return redirect()->to('admin/events')
                ->with('error', 'Event not found.');
        }

        $registrations = $registrationModel
            ->getRegistrationsForEvent((int)$eventId);

        return view('admin/attendance/list', [
            'event'         => $event,
            'registrations' => $registrations,
        ]);
    }

    public function checkIn($registrationId)
    {
        $attendanceModel = new AttendanceModel();
        $registrationModel = new RegistrationModel();

        $registration = $registrationModel
            ->find($registrationId);

        if (!$registration) {
            return redirect()->back()
                ->with('error', 'Registration not found.');
        }

        $existing = $attendanceModel
            ->where('registration_id', $registrationId)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'This attendee is already checked in.');
        }

        $attendanceModel->insert([
            'registration_id' => $registrationId,
            'event_id'        => $registration['event_id'],
            'user_id'         => $registration['user_id'],
            'check_in'        => date('Y-m-d H:i:s'),
            'status'          => 'present',
        ]);

        return redirect()->back()
            ->with('success', 'Attendee checked in successfully.');
    }

    public function report($eventId)
    {
        $eventModel = new EventModel();
        $registrationModel = new RegistrationModel();

        $event = $eventModel->find($eventId);

        if (!$event) {
            return redirect()->to('admin/events')
                ->with('error', 'Event not found.');
        }

        $attendance_list = $registrationModel
            ->getRegistrationAndAttendanceForEvent((int)$eventId);

        $total_count = count($attendance_list);

        $present_count = 0;
        $absent_count = 0;
        $no_record_count = 0;

        foreach ($attendance_list as $row) {

            if (!empty($row['check_in'])) {
                $present_count++;
            } else {
                $no_record_count++;
            }

            if (
                isset($row['attendance_status']) &&
                $row['attendance_status'] === 'absent'
            ) {
                $absent_count++;
            }
        }

        return view('admin/attendance/report', [
            'event'            => $event,
            'attendance_list'  => $attendance_list,
            'total_count'      => $total_count,
            'present_count'    => $present_count,
            'absent_count'     => $absent_count,
            'no_record_count'  => $no_record_count,
        ]);
    }
}