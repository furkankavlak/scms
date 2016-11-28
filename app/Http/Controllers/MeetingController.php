<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\User;
use App\Meeting;

use Carbon\Carbon;
use Validator;

class MeetingController extends Controller
{
    public function all()
    {
      $meetings = Meeting::orderBy('status_id', 'asc')->orderBy('start_at', 'asc')->get();
      return view('admin.meetings')->with('meetings', $meetings)->with('title', trans('global.meetings'));
    }

    public function add()
    {
      return view('admin.meeting-form')->with('title', trans('global.add_meeting'));
    }

    public function close($id)
    {
      $meeting = Meeting::find($id);
      if(!$meeting) abort(404);

      return view('admin.meeting')->with('meeting', $meeting)->with('title', $meeting->title);
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'topic' => 'required|min:3',
        'start' => 'required|date_format:d/m/Y H:i',
        'purpose' => 'required|min:3',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $meeting = new Meeting();
      $meeting->topic = trim($request->get('topic'));
      $meeting->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $meeting->purpose = trim($request->get('purpose'));
      $meeting->save();

      return back()->withMessage(trans('global.meeting_added'));

    }

    public function edit($id)
    {
      $meeting = Meeting::find($id);
      if(!$meeting) abort(404);

      return view('admin.meeting-form')->with('meeting', $meeting)->with('title', trans('global.edit_meeting'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'topic' => 'required|min:3',
        'start' => 'required|date_format:d/m/Y H:i',
        'purpose' => 'required|min:3',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $meeting = Meeting::find($id);
      if(!$meeting) abort(404);

      $meeting->topic = trim($request->get('topic'));
      $meeting->start_at = Carbon::createFromFormat('d/m/Y H:i', trim($request->get('start')));
      $meeting->purpose = trim($request->get('purpose'));
      $meeting->save();

      return back()->withMessage(trans('global.meeting_edited'));

    }

    public function finishMeeting($id)
    {
      $meeting = Meeting::find($id);
      if(!$meeting) abort(404);

      $users = User::orderBy('group_id', 'desc')->orderBy('name', 'asc')->get();

      return view('admin.meeting-close')->with('meeting', $meeting)->with('users', $users)->with('title', trans('global.close_meeting'));
    }

    public function closeMeeting(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'status' => 'required|integer',
        'summary' => 'required|min:3',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $meeting = Meeting::find($id);
      if(!$meeting) abort(404);

      $meeting->status_id = trim($request->get('status'));
      $meeting->summary = trim($request->get('summary'));
      if($meeting->closed_at == null)
        $meeting->closed_at = Carbon::now();

      $meeting->participants()->sync($request->get('participant') ?: []);
      // foreach($request->get(participant) as $participant)
      // $meeting->participants()->attach($participant);

      $meeting->save();

      return back()->withMessage(trans('global.meeting_closed'));

    }

    public function delete($id)
    {
      $meeting= Meeting::find($id);
      $meeting->delete();

      return redirect('management/meeting/list')->withMessage(trans('global.meeting_deleted'));

    }
}
