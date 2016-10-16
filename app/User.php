<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'group_id', 'team_id', 'department_id', 'name', 'student_number', 'email', 'phone', 'birthday', 'photo', 'password', 'whatsapp',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    public function department()
    {
      return $this->belongsTo('App\Department', 'department_id');
    }

    public function team()
    {
      return $this->belongsTo('App\Team', 'team_id');
    }


    public function group()
    {
      $groups = array(
        1 => 'Member',
        10 => 'Chairman of the Board',
        11 => 'Member of the Board',
        99 => 'Old Member'
      );
      return $groups[$this->group_id];
    }

    public function photo($size)
    {
      return url('photos/profile/'.$size.'/'.($this->photo ? $this->photo : 'default').'.jpg');
    }

    public function grade()
    {
      $grades = array(
        0 => 'Prep Student',
        1 => '1st',
        2 => '2nd',
        3 => '3rd',
        4 => '4th',
        5 => 'Graduated'
      );
      return $grades[$this->grade];
    }

    public function gender()
    {
      $grades = array(
        1 => 'Male',
        2 => 'Female'
      );
      return $grades[$this->gender];
    }


}
