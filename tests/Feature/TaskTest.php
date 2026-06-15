<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Test description',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Test Task']);
    }

    public function test_user_cannot_see_others_tasks(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $task = $userA->tasks()->create(['title' => 'Private task']);

        $response = $this->actingAs($userB, 'sanctum')->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(403);
    }
}
