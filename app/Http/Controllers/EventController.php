<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Event;
use App\EventApplication;
use App\Organizer;

use Carbon\Carbon;
use Validator;
use Image;

class EventController extends Controller
{

    public function all()
    {
      $events = Event::orderBy('id', 'asc')->get();
      return view('admin.events')->with('events', $events)->with('title', trans('global.events'));
    }

    public function show($id)
    {
      $event = Event::find($id);
      if(!$event) abort(404);

      return view('admin.event')->with('event', $event)->with('title', $event->name);
    }

    public function add()
    {
      return view('admin.event-form')->with('title', trans('global.add_event'));
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3|unique:events',
        'start' => 'required|date_format:d/m/Y H:i',
        'end' => 'required|date_format:d/m/Y H:i',
        'place' => 'required|min:3',
        'link' => 'url',
        'organizer' => 'required_without:other_organizer',
        'other_organizer' => 'min:2|unique:organizers,name|required_without:organizer|required_if:organizer,other',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      if(intval($request->get('organizer'))>0){
        $organizer_id = intval($request->get('organizer'));
      } elseif(intval($request->get('organizer'))=='other' && trim($request->get('other_organizer'))!=''){
        $organizer = new Organizer();
        $organizer->name = trim($request->get('other_organizer'));
        $organizer->save();
        $organizer_id = $organizer->id;
      } else {
        $organizer_id = 0;
      }

      $event = new Event();
      $event->name = trim($request->get('name'));
      $event->slug = trim($request->get('slug'));
      $event->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $event->end_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('end')));
      $event->place = trim($request->get('place'));
      $event->address = trim($request->get('address'));
      $event->description = trim($request->get('description'));
      $event->link = trim($request->get('link'));
      $event->price = doubleval(str_replace(',', '.', $request->get('price')));
      $event->quota = intval($request->get('quota'));
      $event->organizer_id = $organizer_id;
      $event->application_form = intval($request->get('application_form'));
      $event->hide_quota = intval($request->get('hide_quota'));
      $event->save();

      if($request->file('photo')){
          $img = Image::make($request->file('photo')->getRealPath());
          $filename  = $event->id.'-'.trim($request->get('slug')).'-'.substr(time(), 4, 6).rand(100,999);

          $img->backup();
          $img
            ->resize(1080, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); } )
            ->save('images/event/big/' . $filename . '.jpg');

          $img->reset();
          $img
            ->resize(480, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); })
            ->save('images/event/medium/' . $filename . '.jpg');


          $event->photo = $filename;
          $event->save();
      }

      return back()->withMessage(trans('global.event_added'));

    }

    public function edit($id)
    {
      $event = Event::find($id);
      if(!$event) abort(404);

      return view('admin.event-form')->with('event', $event)->with('title', trans('global.edit_event'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3',
        'start' => 'required|date_format:d/m/Y H:i',
        'end' => 'required|date_format:d/m/Y H:i',
        'place' => 'required|min:3',
        'link' => 'url',
        'organizer' => 'required_without:other_organizer',
        'other_organizer' => 'min:2|unique:organizers,name|required_without:organizer|required_if:organizer,other',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $event = Event::find($id);
      if(!$event) abort(404);

      if(intval($request->get('organizer'))>0){
        $organizer_id = intval($request->get('organizer'));
      } elseif(intval($request->get('organizer'))=='other' && trim($request->get('other_organizer'))!=''){
        $organizer = new Organizer();
        $organizer->name = trim($request->get('other_organizer'));
        $organizer->save();
        $organizer_id = $organizer->id;
      } else {
        $organizer_id = 0;
      }

      $event->name = trim($request->get('name'));
      $event->slug = trim($request->get('slug'));
      $event->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $event->end_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('end')));
      $event->place = trim($request->get('place'));
      $event->address = trim($request->get('address'));
      $event->description = trim($request->get('description'));
      $event->link = trim($request->get('link'));
      $event->price = doubleval(str_replace(',', '.', $request->get('price')));
      $event->quota = intval($request->get('quota'));
      $event->organizer_id = $organizer_id;
      $event->application_form = intval($request->get('application_form'));
      $event->hide_quota = intval($request->get('hide_quota'));
      $event->save();

      if($request->file('photo')){
          $img = Image::make($request->file('photo')->getRealPath());
          $filename  = $event->id.'-'.trim($request->get('slug')).'-'.substr(time(), 4, 6).rand(100,999);

          $img->backup();
          $img
            ->resize(1080, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); } )
            ->save('images/event/big/' . $filename . '.jpg');

          $img->reset();
          $img
            ->resize(480, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); })
            ->save('images/event/medium/' . $filename . '.jpg');


          $event->photo = $filename;
          $event->save();
      }

      return back()->withMessage(trans('global.event_edited'));

    }

    public function delete($id)
    {
      $event = Event::find($id);
      $event->delete();

      return back()->withMessage(trans('global.event_deleted'));
    }

    public function deleteApplication($id)
    {
      $application = EventApplication::find($id);
      $application->delete();

      return back()->withMessage(trans('global.application_deleted'));
    }
}
