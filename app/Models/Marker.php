<?php

// app/Marker.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marker extends Model
{
    protected $fillable = ['user_id', 'marker_title','lat', 'long', 'icon','flag_lat', 'flag_long', 'color', 'status'];

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
       // Define the relationship with the Comment model
       public function comments()
       {
           return $this->hasMany(MarkerComment::class);
       }

       public function todo()
       {
           return $this->hasMany(MarkerTodo::class);
       }

       public function note()
       {
           return $this->hasMany(MarkerNote::class);
       }

       public function hazards()
       {
           return $this->hasMany(MarkerHazard::class);
       }
       public function hazardsData()
       {
           return $this->hasMany(Hazard::class, 'marker_id');
       }
}
