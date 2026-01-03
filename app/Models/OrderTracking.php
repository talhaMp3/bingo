<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTracking extends Model
{
    protected $table = 'order_tracking';

    protected $guarded = [];

    protected $casts = [
        'dispatch_date'      => 'date',
        'expected_delivery'  => 'date',
        'total_amount'       => 'float',
        'advance_amount'     => 'float',
        'remaining_amount'   => 'float',
    ];
}
