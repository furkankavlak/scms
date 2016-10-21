<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\User;

use Carbon\Carbon;
use Validator;

class UserController extends Controller
{

    public function all()
    {
      $users = User::where('confirmed', 1)->orderBy('id', 'asc')->get();
      return view('admin.users')->with('users', $users)->with('title', trans('global.members'));
    }

    public function applications()
    {
      $users = User::where('confirmed', 0)->orderBy('id', 'asc')->get();
      return view('admin.users')->with('users', $users)->with('title', trans('global.applications'));
    }

    public function show($id)
    {
      $user = User::find($id);
      if(!$user) abort(404);
      
      return view('admin.user')->with('user', $user)->with('title', $user->name);
    }

    public function edit($id)
    {
      $user = User::find($id);
      if(!$user) abort(404);

      return view('admin.user-form')->with('user', $user)->with('title', trans('global.edit_member'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'group' => 'required|integer|min:1',
        'team' => 'required|integer',
        'department' => 'required|integer|min:1',
        'student_number' => 'required|integer',
        'grade' => 'required|integer',
        'gender' => 'required|integer|min:1',
        'name' => 'required|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required',
        'birthday' => 'required|date_format:d/m/Y',
        'website' => 'url'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $user = User::find($id);
      if(!$user) abort(404);

      $whatsapp = $request->get('whatsapp')==1 ? 1 : 0;

      $user->group_id = trim($request->get('group'));
      $user->team_id = trim($request->get('team'));
      $user->department_id = trim($request->get('department'));
      $user->student_number = trim($request->get('student_number'));
      $user->grade = trim($request->get('grade'));
      $user->gender = trim($request->get('gender'));
      $user->birthday = Carbon::createFromFormat('d/m/Y', $request->get('birthday'));
      $user->name = trim($request->get('name'));
      $user->email = trim($request->get('email'));
      $user->phone = trim($request->get('phone'));
      $user->email = trim($request->get('email'));
      $user->website = trim($request->get('website'));
      $user->bio = trim($request->get('bio'));
      $user->whatsapp = $whatsapp;

      $user->save();

      return back()->withMessage(trans('global.member_edited'));

    }

    public function confirm($id)
    {
      $user = User::find($id);
      $user->confirmed = 1;
      $user->save();

      return back()->withMessage(trans('global.member_confirmed'))->with('color', 'success');
    }

    public function reject($id)
    {
      $user = User::find($id);
      $user->confirmed = 2;
      $user->save();

      return back()->withMessage(trans('global.member_rejected'))->with('color', 'warning');
    }

    public function delete($id)
    {
      $user = User::find($id);
      $user->delete();

      return back()->withMessage(trans('global.member_deleted'));
    }
}
