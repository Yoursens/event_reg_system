<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'event_id';

    protected $allowedFields = [
        'category_id',
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'capacity',
        'status',
        'created_by'
    ];

    protected $returnType = 'array';

    public function getEventsWithCategory($keyword = null, $perPage = 10, $page = 1, $status = null)
    {
        $builder = $this->db->table('events');

        $builder->select('events.*, categories.name AS category_name');

        $builder->join(
            'categories',
            'categories.category_id = events.category_id',
            'left'
        );

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('events.title', $keyword)
                    ->orLike('events.description', $keyword)
                    ->groupEnd();
        }

        if (!empty($status)) {
            $builder->where('events.status', $status);
        }

        $builder->orderBy('events.event_date', 'DESC');

        return $builder
            ->get($perPage, ($page - 1) * $perPage)
            ->getResultArray();
    }

    public function countUpcomingEvents(): int
    {
        return $this->where('event_date >=', date('Y-m-d'))
                    ->whereIn('status', ['scheduled', 'ongoing'])
                    ->countAllResults();
    }
}