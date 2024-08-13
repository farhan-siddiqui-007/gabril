<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hazard extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon','name_sp'];

    public function getNameAttribute($value)
{
    return  $this->attributes['name']= str_replace(['_', '-'], ' ', $value);
}
public function marker()
{
    return $this->belongsTo(Marker::class);
}
}
