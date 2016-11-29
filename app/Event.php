<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];


    public function organizer()
    {
      return $this->hasOne('App\Organizer', 'id', 'organizer_id');
    }
    public function applications()
    {
      // return $this->hasMany('App\User', 'id');
      return $this->hasMany('App\EventApplication', 'event_id');
    }
}
