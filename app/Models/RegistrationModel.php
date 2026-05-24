<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table = 'registrations';

    protected $primaryKey = 'registration_id';

    protected $returnType = 'array';

    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'user_id',
        'event_id',
        'status',
        'registered_at',
        'cancelled_at',
        'cancellation_reason',
        'payment_status',
        'payment_amount',
        'notes',
        'qr_code',
        'confirmation_code'
    ];

    protected $useTimestamps = false;

    // =====================================================
    // USER REGISTRATIONS
    // =====================================================

    public function getRegistrationsByUser($userId)
    {
        return $this->select('
                registrations.*,
                events.title as event_title,
                events.event_date,
                events.location
            ')
            ->join('events', 'events.event_id = registrations.event_id')
            ->where('registrations.user_id', $userId)
            ->orderBy('registrations.registered_at', 'DESC')
            ->findAll();
    }

    // =====================================================
    // COUNT REGISTRATIONS
    // =====================================================

    public function countRegistrations($eventId)
    {
        return $this->where('event_id', $eventId)
            ->countAllResults();
    }

    // =====================================================
    // COUNTS BY EVENT IDS
    // =====================================================

    public function getRegistrationCountsByEventIds(array $eventIds): array
    {
        $eventIds = array_values(
            array_filter(
                array_map('intval', $eventIds)
            )
        );

        if (!$eventIds) {
            return [];
        }

        $rows = $this->select('event_id, COUNT(*) as reg_count')
            ->whereIn('event_id', $eventIds)
            ->groupBy('event_id')
            ->findAll();

        $counts = [];

        foreach ($rows as $row) {
            $counts[(int)$row['event_id']] = (int)$row['reg_count'];
        }

        return $counts;
    }

    // =====================================================
    // CHECK USER REGISTERED EVENTS
    // =====================================================

    public function getUserRegisteredEventIdLookup(int $userId, array $eventIds): array
    {
        $eventIds = array_values(
            array_filter(
                array_map('intval', $eventIds)
            )
        );

        if ($userId <= 0 || !$eventIds) {
            return [];
        }

        $rows = $this->select('event_id')
            ->where('user_id', $userId)
            ->whereIn('event_id', $eventIds)
            ->findAll();

        $lookup = [];

        foreach ($rows as $row) {
            $lookup[(int)$row['event_id']] = true;
        }

        return $lookup;
    }

    // =====================================================
    // COUNT USER REGISTRATIONS
    // =====================================================

    public function countByUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        return (int)$this->where('user_id', $userId)
            ->countAllResults();
    }

    // =====================================================
    // GET REGISTRATIONS FOR EVENT
    // =====================================================

    public function getRegistrationsForEvent(int $eventId): array
    {
        if ($eventId <= 0) {
            return [];
        }

        return $this->select('
                registrations.*,
                users.full_name,
                users.email,
                users.username
            ')
            ->join('users', 'users.user_id = registrations.user_id')
            ->where('registrations.event_id', $eventId)
            ->orderBy('registrations.registered_at', 'DESC')
            ->findAll();
    }

    // =====================================================
    // GET REGISTRATION + ATTENDANCE
    // =====================================================

    public function getRegistrationAndAttendanceForEvent(int $eventId): array
    {
        if ($eventId <= 0) {
            return [];
        }

        return $this->select('
                registrations.*,
                users.full_name,
                users.email,
                users.username,
                attendance.check_in,
                attendance.check_out,
                attendance.status as attendance_status
            ')
            ->join('users', 'users.user_id = registrations.user_id')
            ->join(
                'attendance',
                'attendance.registration_id = registrations.registration_id',
                'left'
            )
            ->where('registrations.event_id', $eventId)
            ->orderBy('registrations.registered_at', 'DESC')
            ->findAll();
    }
}