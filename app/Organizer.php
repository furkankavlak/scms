<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    public function photos()
    {
      return $this->hasMany('App\Event', 'organizer_id');
    }
}
