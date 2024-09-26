<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_product_id',
        'product_product_id',
        'name',
        'plan_type',
        'description',
        'details',
        'status',
        'livemode',
        'amount',
        'currency',
        'interval_count',
        'interval'
    ];
}
