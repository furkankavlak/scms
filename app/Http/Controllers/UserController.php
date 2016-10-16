<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\User;

class UserController extends Controller
{
    public function all()
    {
      $users = User::orderBy('id', 'asc')->get();
      return view('admin.users')->with('users', $users)->with('title', 'Members');
    }
}
