<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'branch_id', 'rating', 'review', 'title', 'comment', 'status', 'is_verified'])]
class Review extends Model
{
    //
}
