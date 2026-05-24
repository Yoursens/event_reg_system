<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\RegistrationModel;

class Events extends BaseController
{
    protected $eventModel;
    protected $categoryModel;
    protected $regModel;

    public function __construct()
    {
        $this->eventModel    = new EventModel();
        $this->categoryModel = new CategoryModel();
        $this->regModel      = new RegistrationModel();
    }

    /*
    |--------------------------------------------------------------------------
    | EVENTS LIST
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $keyword = $this->request->getGet('q');
        $status  = $this->request->getGet('status');

        $events = $this->eventModel->getEventsWithCategory(
            $keyword,
            10,
            1,
            $status
        );

        $eventIds = array_values(array_map(
            static fn ($e) => (int) $e['event_id'],
            $events ?? []
        ));

        return view('admin/events/index', [
            'events'          => $events,
            'q'               => $keyword,
            'status'          => $status,
            'countsByEventId' => $this->regModel
                ->getRegistrationCountsByEventIds($eventIds),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW CREATE FORM
    |--------------------------------------------------------------------------
    */
    public function new()
    {
        return view('admin/events/create', [
            'categories' => $this->categoryModel
                ->orderBy('name', 'ASC')
                ->findAll(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE EVENT
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $rules = [

            'title'       => 'required|min_length[3]',

            'event_date'  => 'required|valid_date',

            'location'    => 'required',

            'capacity'    => 'required|numeric',

            'category_id' => 'permit_empty',

            'status'      => 'required|in_list[scheduled,ongoing,completed,cancelled]',
        ];

        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->eventModel->save([

            'title'       => $this->request->getPost('title'),

            'description' => $this->request->getPost('description'),

            'event_date'  => $this->request->getPost('event_date'),

            'start_time'  => $this->request->getPost('start_time'),

            'end_time'    => $this->request->getPost('end_time'),

            'location'    => $this->request->getPost('location'),

            'capacity'    => $this->request->getPost('capacity'),

            'category_id' => $this->request->getPost('category_id'),

            'status'      => $this->request->getPost('status')
                ?: 'scheduled',

            'created_by'  => session()->get('user_id'),
        ]);

        return redirect()
            ->to('/admin/events')
            ->with('success', 'Event created successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $event = $this->eventModel->find($id);

        if (!$event) {

            return redirect()
                ->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        return view('admin/events/edit', [

            'event' => $event,

            'categories' => $this->categoryModel
                ->orderBy('name', 'ASC')
                ->findAll(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW EVENT
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $event = $this->eventModel->find($id);

        if (!$event) {

            return redirect()
                ->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $categoryName = null;

        if (!empty($event['category_id'])) {

            $cat = $this->categoryModel
                ->find((int) $event['category_id']);

            $categoryName = $cat['name'] ?? null;
        }

        $regCount = $this->regModel
            ->countRegistrations((int) $event['event_id']);

        return view('admin/events/show', [

            'event'        => $event,

            'categoryName' => $categoryName,

            'regCount'     => $regCount,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE EVENT
    |--------------------------------------------------------------------------
    */
    public function update($id)
    {
        $event = $this->eventModel->find($id);

        if (!$event) {

            return redirect()
                ->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $rules = [

            'title'       => 'required|min_length[3]',

            'event_date'  => 'required|valid_date',

            'location'    => 'required',

            'capacity'    => 'required|numeric',

            'category_id' => 'permit_empty',

            'status'      => 'required|in_list[scheduled,ongoing,completed,cancelled]',
        ];

        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->eventModel->update($id, [

            'title'       => $this->request->getPost('title'),

            'description' => $this->request->getPost('description'),

            'event_date'  => $this->request->getPost('event_date'),

            'start_time'  => $this->request->getPost('start_time'),

            'end_time'    => $this->request->getPost('end_time'),

            'location'    => $this->request->getPost('location'),

            'capacity'    => $this->request->getPost('capacity'),

            'category_id' => $this->request->getPost('category_id'),

            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()
            ->to('/admin/events')
            ->with('success', 'Event updated successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE EVENT
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        $event = $this->eventModel->find($id);

        if (!$event) {

            return redirect()
                ->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $this->eventModel->delete($id);

        return redirect()
            ->to('/admin/events')
            ->with('success', 'Event deleted successfully!');
    }
}