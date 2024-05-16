<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hazard extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon'];

    public function getNameAttribute($value)
{
    return  $this->attributes['name']= str_replace(['_', '-'], ' ', $value);
}

}
