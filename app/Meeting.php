<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use SoftDeletes;

    /**
     * Soft Delete Date.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];


    /**
     * Status Ids
     *
     * @var array
     */
    private static $status_ids = array(
        0 => 'Waiting',
        1 => 'Finished',
        2 => 'Snoozed',
        3 => 'Cancelled'
      );

    public function participants(){
      return $this->belongsToMany('App\User', 'meeting_users', 'meeting_id', 'user_id');
    }


    public function isParticipant($id)
    {
      return $this->participants->contains($id);
    }
    public function status()
    {
      return self::$status_ids[$this->status_id];
    }


    public static function getStatusIds()
    {
      return self::$status_ids;
    }

    public function isClosed(){
      return $this->status_id > 0;
    }
}
