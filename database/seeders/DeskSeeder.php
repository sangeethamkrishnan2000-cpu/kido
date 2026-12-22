<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Desk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Branch::all()->each(function ($branch) {
            Desk::factory()->count(10)->for($branch)->sequence(fn ($sequence) => ['name' => 'T' . $sequence->index + 1])->create(); 
        });
    }
}
