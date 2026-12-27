<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_task_stats_and_overdue_count(): void
    {
        $user = User::factory()->create();

        Task::factory()->create(['user_id' => $user->id, 'status' => 'selesai', 'deadline_at' => now()->addDay()]);
        Task::factory()->create(['user_id' => $user->id, 'status' => 'selesai', 'deadline_at' => now()->subDay()]);
        Task::factory()->create(['user_id' => $user->id, 'status' => 'dikerjakan', 'deadline_at' => now()->addDays(2)]);
        Task::factory()->create(['user_id' => $user->id, 'status' => 'belum', 'deadline_at' => now()->subDay()]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('50%')
            ->assertSee('2 / 4 selesai')
            ->assertSee('1 terlambat');
    }

    public function test_user_can_mark_own_reminder_as_read_but_not_others(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $task = Task::factory()->create(['user_id' => $owner->id, 'title' => 'Laporan Akhir']);
        $reminder = Reminder::create([
            'task_id'   => $task->id,
            'remind_at' => now(),
            'level'     => 'H-1',
            'is_read'   => false,
        ]);

        // User lain ditolak.
        $this->actingAs($other)->patch("/reminders/{$reminder->id}/read")->assertForbidden();
        $this->assertFalse($reminder->fresh()->is_read);

        // Pemilik melihat pengingat lalu menandai dibaca.
        $this->actingAs($owner)->get('/dashboard')->assertSee('Laporan Akhir');
        $this->actingAs($owner)->patch("/reminders/{$reminder->id}/read")->assertRedirect();
        $this->assertTrue($reminder->fresh()->is_read);

        // Tidak lagi tampil setelah dibaca.
        $this->actingAs($owner)->get('/dashboard')->assertSee('Belum ada pengingat.');
    }
}
