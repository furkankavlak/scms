<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Team;

use Validator;

class TeamController extends Controller
{
    public function all()
    {
      $teams = Team::orderBy('id', 'asc')->get();
      return view('admin.teams')->with('teams', $teams)->with('title', trans('global.teams'));
    }

    public function add()
    {
      return view('admin.team-form')->with('title', trans('global.add_team'));
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3|unique:teams'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $team = new Team();
      $team->name = trim($request->get('name'));
      $team->slug = trim($request->get('slug'));
      $team->save();

      return back()->withMessage(trans('global.team_added'));

    }

    public function edit($id)
    {
      $team = Team::find($id);
      if(!$team) abort(404);

      return view('admin.team-form')->with('team', $team)->with('title', trans('global.edit_team'));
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

      $team = Team::find($id);
      if(!$team) abort(404);

      $team->name = trim($request->get('name'));
      $team->slug = trim($request->get('slug'));
      $team->save();

      return back()->withMessage(trans('global.team_edited'));

    }

    public function delete($id)
    {
      $team= Team::find($id);
      $team->delete();

      return back()->withMessage(trans('global.team_deleted'));

    }
}
