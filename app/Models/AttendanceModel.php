<?php
namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table         = 'attendance';
    protected $primaryKey    = 'attendance_id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'registration_id',
        'check_in',
        'check_out',
        'status',
    ];
}