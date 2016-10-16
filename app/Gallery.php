<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];



    public function event()
    {
      return $this->hasOne('App\Event', 'id', 'event_id');
    }

    public function photos()
    {
      return $this->hasMany('App\Photo', 'gallery_id', 'id');
    }
}
