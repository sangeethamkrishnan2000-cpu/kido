<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'no_of_seats', 'is_available', 'branch_id'])]
class Desk extends Model
{
 
 public function branch(){
    return $this->belongsTo(Branch::class);
 }

}
