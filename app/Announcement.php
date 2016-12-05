<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Carbon\Carbon;

class Announcement extends Model
{
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    public function author()
    {
      return $this->hasOne('App\User', 'id', 'author_id');
    }

    public function date()
    {
      Carbon::setLocale('es');
    }
}
