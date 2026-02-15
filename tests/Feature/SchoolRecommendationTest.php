<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SchoolRecommendationTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
            'role' => 'student',
            'phone' => '08123456789'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['access_token', 'data']);
    }

    public function test_user_can_login()
    {
        \App\Models\User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'student'
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'jane@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['access_token']);
    }

    public function test_user_can_create_student_profile()
    {
        $user = \App\Models\User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($user)->putJson('/api/student/profile', [
            'full_name' => 'John Student',
            'preferred_level' => 'SMA',
            'interest' => 'Science'
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['full_name' => 'John Student']);
    }

    public function test_user_can_get_recommendations()
    {
        // Seed database first for this test if needed, or rely on DatabaseSeeder ran previously
        // But tests run on separate DB usually or transaction.
        // Assuming RefreshDatabase is used, we need to seed.
        $this->seed();

        $user = \App\Models\User::factory()->create(['role' => 'student']);
        $user->student()->create(['full_name' => 'Test Student']);

        $response = $this->actingAs($user)->postJson('/api/recommendations', [
            'preferred_level' => 'SMA',
            'interest' => 'IPA',
            'max_budget' => 20000000
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['results']);
    }
}