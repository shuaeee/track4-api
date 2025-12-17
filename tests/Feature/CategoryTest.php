<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_categories(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        Category::factory()->count(3)->create();

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
                         ->getJson('/api/categories');

        $response->assertStatus(200);
    }
}
