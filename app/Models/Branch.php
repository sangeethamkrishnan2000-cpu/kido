<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'location', 'opening_time', 'closing_time'])]
class Branch extends Model
{
    //

    public function desk() {
        return $this->hasMany(Desk::class);
    }
}
