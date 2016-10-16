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

    public function photo($size)
    {
      return url('photos/'.$size.'/'.($this->photo ? $this->photo : 'default').'.jpg');
    }


}
