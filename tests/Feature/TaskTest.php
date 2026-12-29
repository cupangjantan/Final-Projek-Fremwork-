<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'title'       => 'Laporan Praktikum',
            'deadline_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'priority'    => 'tinggi',
            'status'      => 'belum',
        ], $override);
    }

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', $this->payload())
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', ['title' => 'Laporan Praktikum', 'user_id' => $user->id]);
    }

    public function test_title_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', $this->payload(['title' => '']))
            ->assertSessionHasErrors('title');
    }

    public function test_invalid_priority_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', $this->payload(['priority' => 'darurat']))
            ->assertSessionHasErrors('priority');
    }

    public function test_excessive_est_minutes_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', $this->payload(['est_minutes' => 10081]))
            ->assertSessionHasErrors('est_minutes');
    }

    public function test_user_cannot_view_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task  = Task::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->get("/tasks/{$task->id}")->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task  = Task::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->delete("/tasks/{$task->id}")->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    public function test_index_shows_only_own_tasks(): void
    {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'title' => 'Tugas Saya']);
        Task::factory()->create(['title' => 'Tugas Orang Lain']);

        $this->actingAs($user)->get('/tasks')
            ->assertSee('Tugas Saya')
            ->assertDontSee('Tugas Orang Lain');
    }

    public function test_completed_at_is_set_when_status_is_selesai(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', $this->payload(['status' => 'selesai']));

        $this->assertNotNull(Task::first()->completed_at);
    }

    public function test_overdue_task_is_flagged(): void
    {
        $task = Task::factory()->make(['deadline_at' => now()->subDay(), 'status' => 'belum']);
        $finishedLate = Task::factory()->make([
            'deadline_at'  => now()->subDays(2),
            'status'       => 'selesai',
            'completed_at' => now()->subDay(),
        ]);
        $finishedOnTime = Task::factory()->make([
            'deadline_at'  => now()->subDay(),
            'status'       => 'selesai',
            'completed_at' => now()->subDays(2),
        ]);

        $this->assertTrue($task->isOverdue());
        $this->assertTrue($finishedLate->isOverdue());
        $this->assertFalse($finishedOnTime->isOverdue());
    }

    public function test_overdue_scope_includes_tasks_finished_late(): void
    {
        $user = User::factory()->create();

        Task::factory()->create(['user_id' => $user->id, 'deadline_at' => now()->subDay(), 'status' => 'belum']);
        Task::factory()->create([
            'user_id'      => $user->id,
            'deadline_at'  => now()->subDays(2),
            'status'       => 'selesai',
            'completed_at' => now()->subDay(),
        ]);
        Task::factory()->create([
            'user_id'      => $user->id,
            'deadline_at'  => now()->subDay(),
            'status'       => 'selesai',
            'completed_at' => now()->subDays(2),
        ]);

        $this->assertSame(2, $user->tasks()->overdue()->count());
    }

    public function test_filter_by_priority_and_search(): void
    {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'title' => 'Alpha', 'priority' => 'tinggi']);
        Task::factory()->create(['user_id' => $user->id, 'title' => 'Beta', 'priority' => 'rendah']);

        $this->actingAs($user)->get('/tasks?priority=tinggi')
            ->assertSee('Alpha')->assertDontSee('Beta');

        $this->actingAs($user)->get('/tasks?search=Beta')
            ->assertSee('Beta')->assertDontSee('Alpha');
    }

        public function test_user_can_update_own_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id, 'status' => 'belum']);

        $this->actingAs($user)
            ->put("/tasks/{$task->id}", $this->payload([
                'title'  => 'Judul Baru',
                'status' => 'selesai',
            ]))
            ->assertRedirect(route('tasks.index'));

        $task->refresh();
        $this->assertSame('Judul Baru', $task->title);
        $this->assertSame('selesai', $task->status);
        $this->assertNotNull($task->completed_at);
    }

    public function test_user_cannot_update_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task  = Task::factory()->create(['user_id' => $owner->id, 'title' => 'Asli']);

        $this->actingAs($other)
            ->put("/tasks/{$task->id}", $this->payload(['title' => 'Diubah Orang Lain']))
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Asli']);
    }
}