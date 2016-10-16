<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\User;

class UserController extends Controller
{
  
    public function all()
    {
      $users = User::where('confirmed', 1)->orderBy('id', 'asc')->get();
      return view('admin.users')->with('users', $users)->with('title', trans('admin.members'));
    }

    public function applications()
    {
      $users = User::where('confirmed', 0)->orderBy('id', 'asc')->get();
      return view('admin.applications')->with('users', $users)->with('title', trans('admin.applications'));
    }

    public function show($id)
    {
      $user = User::find($id);
      return view('admin.user')->with('user', $user)->with('title', $user->name);
    }

    public function confirm($id)
    {
      $user = User::find($id);
      $user->confirmed = 1;
      $user->save();

      return back()->withMessage("Member confirmed.")->with('color', 'success');
    }

    public function reject($id)
    {
      $user = User::find($id);
      $user->confirmed = 2;
      $user->save();

      return back()->withMessage("Member rejected.")->with('color', 'warning');
    }

    public function delete($id)
    {
      $user = User::find($id);
      $user->delete();

      return back()->withMessage("Member deleted.");
    }
}
