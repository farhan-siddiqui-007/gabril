<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $fillable = ['body','comment_id','user_id'];

    public function comment()
    {
        return $this->belongsTo('App\Comment');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
