<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'location', 'opening_time', 'closing_time', 'cuisines', 'address', 'images', 'facilities'])]
class Branch extends Model
{
    //
    use HasFactory;
    public function desk() {
        return $this->hasMany(Desk::class);
    }
    public function casts(): array {
        return ['facilities' => 'array'];
    }
}
