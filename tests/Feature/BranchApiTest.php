<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Desk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_branches_are_paginated_ten_per_page(): void
    {
        Branch::factory()->count(12)->create();

        $this->getJson('/api/branches')
            ->assertStatus(200)
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('total', 12);
    }

    public function test_desks_are_listed_only_for_the_given_branch(): void
    {
        $branch = Branch::factory()->create();
        Desk::factory()->count(3)->for($branch)->create();
        Desk::factory()->count(2)->create(); // desks in other branches

        $this->getJson("/api/branches/{$branch->id}/desks")
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_desks_for_an_unknown_branch_return_404(): void
    {
        $this->getJson('/api/branches/999/desks')
            ->assertStatus(404)
            ->assertJson(['message' => 'Branch not found']);
    }
}
