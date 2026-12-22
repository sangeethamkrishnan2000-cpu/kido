<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
#[Fillable(['title',
        'description',
        'code',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'start_date',
        'end_date',
        'usage_limit',
        'usage_per_user',
        'used_count',
        'status'])]
class Offer extends Model
{
    
}
