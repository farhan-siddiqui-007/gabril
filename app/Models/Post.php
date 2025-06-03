<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'repost_post_id','title', 'content','user_id','image','video_url','post_type'
    ];
    public function likes()
    {
        return $this->hasMany('App\Models\Like');
    }
    public function comments()
    {
        return $this->hasMany('App\Models\Comment');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function repostedFrom()
    {
        return $this->belongsTo(Post::class, 'repost_post_id');
    }

    public function reposts()
    {
        return $this->hasMany(Post::class, 'repost_post_id');
    }
}
