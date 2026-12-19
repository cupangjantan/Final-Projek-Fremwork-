<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_h3_reminder(): void
    {
        $task = Task::factory()->create(['deadline_at' => now()->addDays(3)]);

        $this->artisan('reminders:send')->assertSuccessful();

        $this->assertDatabaseHas('reminders', ['task_id' => $task->id, 'level' => 'H-3']);
    }

    public function test_creates_h1_and_h0_reminders(): void
    {
        $h1 = Task::factory()->create(['deadline_at' => now()->addDay()]);
        $h0 = Task::factory()->create(['deadline_at' => now()]);

        $this->artisan('reminders:send');

        $this->assertDatabaseHas('reminders', ['task_id' => $h1->id, 'level' => 'H-1']);
        $this->assertDatabaseHas('reminders', ['task_id' => $h0->id, 'level' => 'H0']);
    }

    public function test_running_twice_does_not_duplicate(): void
    {
        Task::factory()->create(['deadline_at' => now()->addDays(3)]);

        $this->artisan('reminders:send');
        $this->artisan('reminders:send');

        $this->assertSame(1, Reminder::count());
    }

    public function test_completed_tasks_get_no_reminder(): void
    {
        Task::factory()->create(['deadline_at' => now()->addDays(3), 'status' => 'selesai']);

        $this->artisan('reminders:send');

        $this->assertSame(0, Reminder::count());
    }
}