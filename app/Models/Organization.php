<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;
    protected $fillable = [
        'organization_type',
        'address',
        'contact_phone',
        'contact_email',
        'state',
        'status',
        'city',
        'name',
        'country',
        'website',
        'admin_id',
        'expires_at',
        'zipcode'
    ];
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function admin()
    {
        return $this->hasOne(User::class,'id','admin_id');
    }
}
