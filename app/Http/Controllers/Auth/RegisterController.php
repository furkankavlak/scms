<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;

use App\User;

use Carbon\Carbon;
use Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'department' => 'required|integer',
            'student_number' => 'required|integer|unique:users',
            'grade' => 'required|integer',
            'gender' => 'required|integer|min:1',
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'required',
            'birthday' => 'required|date_format:d/m/Y',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        $data = array_map('trim', $data);

        $whatsapp = array_key_exists('whatsapp', $data) ? 1 : 0;

        return User::create([
            'department_id' => $data['department'],
            'student_number' => $data['student_number'],
            'grade' => intval($data['grade']),
            'gender' => intval($data['gender']),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'phone' => $data['phone'],
            'birthday' => Carbon::createFromFormat('d/m/Y', $data['birthday']),
            'whatsapp' => $whatsapp,
        ]);
    }
}
