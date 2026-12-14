<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'desk_id', 'branch_id', 'is_active', 'booking_for'])]
class Booking extends Model
{
    //

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function desk() {
        return $this-> belongsTo(Desk::class);
    }

    public function branch() {
        return $this->belongsTo(Branch::class);
    }
}
