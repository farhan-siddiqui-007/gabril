<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'status',
    ];

    /**
     * The group belongs to an organization.
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
