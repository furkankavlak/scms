<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Event;
use App\Announcement;
use App\Gallery;
use Carbon\Carbon;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      return view('home');
    }

    public function events()
    {
      $upcomingEvents = Event::where('start_at', '>=', Carbon::now())->orderBy('start_at', 'asc')->get();
      $pastEvents = Event::where('start_at', '<', Carbon::now())->orderBy('start_at', 'desc')->get();
      return view('events')->with('upcomingEvents', $upcomingEvents)->with('pastEvents', $pastEvents)->with('title', trans('global.events'));
    }

    public function event($id)
    {
      $event = Event::where('slug', $id)->first();
      if(!$event) abort(404);

      return view('event')->with('event', $event)->with('title', $event->name);
    }

    public function galleries()
    {
      $galleries = Gallery::orderBy('id', 'desc')->get();
      return view('galleries')->with('galleries', $galleries)->with('title', trans('global.galleries'));
    }

    public function gallery($id)
    {
      $gallery = Gallery::where('slug', $id)->first();
      return view('gallery')->with('gallery', $gallery)->with('title', $gallery->name);
    }

    public function announcements()
    {
      $announcements = Announcement::orderBy('id', 'desc')->get();
      return view('announcements')->with('announcements', $announcements)->with('title', trans('global.announcements'));
    }

    public function announcement($id)
    {
      $announcement = Announcement::where('slug', $id)->first();
      return view('announcement')->with('announcement', $announcement)->with('title', $announcement->title);
    }
}
