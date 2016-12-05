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
    public function gallery()
    {
      return $this->hasOne('App\Gallery', 'event_id', 'id');
    }

    public function photo($size)
    {
      return url('images/event/'.$size.'/'.($this->photo ? $this->photo : 'default').'.jpg');
    }
    public function price(){
      if($this->price==0)
        return trans('global.free');
      else
        return $this->price . '₺';
    }

    public function date($date){
      if($date=='interval'){
        if(date("dmY", strtotime($this->start_at))==date("dmY", strtotime($this->end_at)))
          return date("d", strtotime($this->start_at)).' '.trans('auth.month_'.date("n", strtotime($this->start_at))).' '.date("Y H:i", strtotime($this->start_at)).' - '.date("H:i", strtotime($this->end_at));
        else
          return $this->date('start') . ' - ' . $this->date('end');
      } else {
        if($date=='start')
          $_date = $this->start_at;
        elseif($date=='end')
          $_date = $this->end_at;
        else
          return false;

        return date("d", strtotime($_date)).' '.trans('auth.month_'.date("n", strtotime($_date))).' '.date("Y H:i", strtotime($_date));
      }
    }
}
