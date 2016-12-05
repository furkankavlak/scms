<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Announcement;

use Auth;
use Validator;

class AnnouncementController extends Controller
{
    public function all()
    {
      $announcements = Announcement::orderBy('id', 'asc')->get();
      return view('admin.announcements')->with('announcements', $announcements)->with('title', trans('global.announcements'));
    }

    public function add()
    {
      return view('admin.announcement-form')->with('title', trans('global.add_announcement'));
    }

    public function show($id)
    {
      $announcement = Announcement::find($id);
      if(!$announcement) abort(404);

      return view('admin.announcement')->with('announcement', $announcement)->with('title', $announcement->title);
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'title' => 'required|min:3',
        'slug' => 'required|min:3|unique:announcements',
        'content' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $announcement = new Announcement();
      $announcement->title = trim($request->get('title'));
      $announcement->slug = trim($request->get('slug'));
      $announcement->content = trim($request->get('content'));
      $announcement->author_id = Auth::user()->id;
      $announcement->save();

      return back()->withMessage(trans('global.announcement_added'));

    }

    public function edit($id)
    {
      $announcement = Announcement::find($id);
      if(!$announcement) abort(404);

      return view('admin.announcement-form')->with('announcement', $announcement)->with('title', trans('global.edit_announcement'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'title' => 'required|min:3',
        'slug' => 'required|min:3',
        'content' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $announcement = Announcement::find($id);
      if(!$announcement) abort(404);

      $announcement->title = trim($request->get('title'));
      $announcement->slug = trim($request->get('slug'));
      $announcement->content = trim($request->get('content'));
      $announcement->save();

      return back()->withMessage(trans('global.announcement_edited'));

    }

    public function delete($id)
    {
      $announcement= Announcement::find($id);
      $announcement->delete();

      return redirect('management/announcement/list')->withMessage(trans('global.announcement_deleted'));

    }
}
