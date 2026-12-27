<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerkuliahanTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/perkuliahan')->assertRedirect('/login');
    }

    public function test_page_shows_own_courses_schedules_and_tasks_with_filters(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $course = $user->courses()->create([
            'code' => 'TIF101',
            'name' => 'Basis Data',
            'credits' => 3,
            'color' => '#3B82F6',
        ]);
        $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '09:40',
            'room' => 'R. 3.2',
        ]);
        $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => 2,
            'start_time' => '10:00',
            'end_time' => '11:40',
            'room' => 'Lab 1',
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Laporan ERD',
            'status' => 'belum',
            'priority' => 'tinggi',
        ]);
        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Makalah Lama',
            'status' => 'selesai',
        ]);

        Task::factory()->create([
            'user_id' => $other->id,
            'title' => 'Tugas Rahasia',
        ]);

        $this->actingAs($user)->get('/perkuliahan')
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('R. 3.2')
            ->assertSee('Lab 1')
            ->assertSee('Laporan ERD')
            ->assertSee('1 dari 2 selesai (50%)')
            ->assertDontSee('Tugas Rahasia');

        $this->actingAs($user)->get('/perkuliahan?day=1&status=belum&q=ERD')
            ->assertOk()
            ->assertSee('R. 3.2')
            ->assertDontSee('Lab 1')
            ->assertSee('Laporan ERD')
            ->assertDontSee('Makalah Lama');
    }

    public function test_user_can_toggle_own_task_status_but_not_others(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id, 'status' => 'belum', 'completed_at' => null]);

        $this->actingAs($other)->patch("/tasks/{$task->id}/toggle")->assertForbidden();
        $this->assertSame('belum', $task->fresh()->status);

        $this->actingAs($owner)->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertSame('selesai', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);

        $this->actingAs($owner)->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertSame('belum', $task->fresh()->status);
        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_tasks_panel_shows_at_most_five_nearest_active_tasks(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 6) as $i) {
            Task::factory()->create([
                'user_id'     => $user->id,
                'title'       => "Tugas ke-{$i}",
                'status'      => 'belum',
                'priority'    => 'sedang',
                'deadline_at' => now()->addDays($i),
            ]);
        }

        $this->actingAs($user)->get('/perkuliahan')
            ->assertOk()
            ->assertSee('Tugas ke-1')
            ->assertSee('Tugas ke-5')
            ->assertDontSee('Tugas ke-6')
            ->assertDontSee('+ Tambah Tugas');
    }
}
