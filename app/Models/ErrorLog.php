<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['file_name', 'line_no', 'message', 'exception'])]
class ErrorLog extends Model
{
    //
}
