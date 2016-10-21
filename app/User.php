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
        'group_id',
        'team_id',
        'department_id',
        'grade',
        'gender',
        'student_number',
        'name',
        'email',
        'phone',
        'birthday',
        'photo',
        'bio',
        'website',
        'password',
        'whatsapp',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    /**
     * Member Groups
     *
     * @var array
     */
    private static $groups = array(
      1 => 'Member',
      10 => 'Chairman of the Board',
      11 => 'Member of the Board',
      99 => 'Old Member'
    );


    /**
     * Member Grades
     *
     * @var array
     */
    private static $grades = array(
        0 => 'Prep Student',
        1 => '1st',
        2 => '2nd',
        3 => '3rd',
        4 => '4th',
        5 => 'Graduated'

        /*
            0 => trans('global.prep_student'),
            1 => trans('global.grade_1st'),
            2 => trans('global.grade_2nd'),
            3 => trans('global.grade_3rd'),
            4 => trans('global.grade_4th'),
            5 => trans('global.graduated'),
        */
      );


      /**
       * Member Genders
       *
       * @var array
       */
    private static $genders = array(
      1 => 'Male',
      2 => 'Female'
      /*
        1 => trans('global.male'),
        2 => trans('global.female'),
      */
    );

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
      return url('photos/profile/'.$size.'/'.($this->photo ? $this->photo : 'default').'.jpg');
    }

    public function group()
    {
      return self::$groups[$this->group_id];
    }

    public function grade()
    {
      return self::$grades[$this->grade];
    }

    public function gender()
    {
      return self::$genders[$this->gender];
    }

    public static function getGroups()
    {
      return self::$groups;
    }

    public static function getGrades()
    {
      return self::$grades;
    }

    public static function getGenders()
    {
      return self::$genders;
    }


}
