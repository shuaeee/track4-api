<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        Product::factory()->count(3)->create();

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
                         ->getJson('/api/products');

        $response->assertStatus(200);
    }
}
