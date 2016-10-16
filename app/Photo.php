<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Photo extends Model
{
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];


    public function gallery()
    {
      return $this->hasOne('App\Gallery', 'id', 'gallery_id');
    }

    public function photo($size)
    {
      return url('photos/gallery/'.$size.'/'.($this->photo ? $this->photo : 'default').'.jpg');
    }
}
