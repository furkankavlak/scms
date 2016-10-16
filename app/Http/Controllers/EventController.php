<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Event;

use Carbon\Carbon;
use Validator;

class EventController extends Controller
{

    public function all()
    {
      $events = Event::orderBy('id', 'asc')->get();
      return view('admin.events')->with('events', $events)->with('title', trans('admin.events'));
    }

    public function add()
    {
      return view('admin.event-form')->with('title', trans('admin.add_event'));
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $event = new Event();
      $event->name = trim($request->get('name'));
      $event->slug = trim($request->get('slug'));
      $event->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $event->end_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('end')));
      $event->place = trim($request->get('place'));
      $event->address = trim($request->get('address'));
      $event->description = trim($request->get('description'));
      $event->save();

      return back()->withMessage(trans('admin.event_added'));

    }

    public function edit($id)
    {
      $event = Event::find($id);
      return view('admin.event-form')->with('event', $event)->with('title', trans('admin.edit_event'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $event = Event::find($id);
      if(!$event) abort(404);

      $event->name = trim($request->get('name'));
      $event->slug = trim($request->get('slug'));
      $event->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $event->end_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('end')));
      $event->place = trim($request->get('place'));
      $event->address = trim($request->get('address'));
      $event->description = trim($request->get('description'));
      $event->save();

      return back()->withMessage(trans('admin.event_edited'));

    }

    public function delete($id)
    {
      $event= Event::find($id);
      $event->delete();

      return back()->withMessage(trans('admin.event_deleted'));

    }
}
