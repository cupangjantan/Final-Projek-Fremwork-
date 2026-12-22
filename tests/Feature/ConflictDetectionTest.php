<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Services\ConflictDetector;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConflictDetectionTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(User $user)
    {
        return $user->courses()->create([
            'code' => 'TIF101',
            'name' => 'Basis Data',
            'credits' => 3,
            'color' => '#3B82F6',
        ]);
    }

    private function makeOrg(User $user)
    {
        return $user->organizations()->create(['name' => 'BEM', 'color' => '#8B5CF6']);
    }

    public function test_dashboard_and_range_detect_task_block_conflict_and_midnight_clip(): void
    {
        $user = User::factory()->create();
        $course = $this->makeCourse($user);
        $day = CarbonImmutable::tomorrow();

        $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => $day->dayOfWeekIso,
            'start_time' => '08:00',
            'end_time' => '10:00',
        ]);

        // Blok pengerjaan 09:00-11:00 bentrok dengan kuliah 08:00-10:00.
        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laporan PWBF',
            'deadline_at' => $day->setTime(11, 0),
            'est_minutes' => 120,
            'status' => 'belum',
        ]);

        // Tugas lintas tengah malam: 23:00 pada $day sampai 01:00 hari berikutnya.
        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Tugas Malam',
            'deadline_at' => $day->addDay()->setTime(1, 0),
            'est_minutes' => 120,
            'status' => 'belum',
        ]);

        // Tugas selesai harus diabaikan.
        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Sudah Beres',
            'deadline_at' => $day->setTime(10, 0),
            'est_minutes' => 60,
            'status' => 'selesai',
        ]);

        $range = (new ConflictDetector)->forRange($user, $day, $day->addDay());
        $todayItems = $range->get($day->toDateString());
        $nextItems = $range->get($day->addDay()->toDateString());

        $this->assertContains('Laporan PWBF', $todayItems->firstWhere('title', 'Basis Data')['conflicts_with']);
        $this->assertContains('Basis Data', $todayItems->firstWhere('title', 'Laporan PWBF')['conflicts_with']);
        $this->assertSame('24:00', $todayItems->firstWhere('title', 'Tugas Malam')['end']);
        $this->assertSame('00:00', $nextItems->firstWhere('title', 'Tugas Malam')['start']);
        $this->assertSame('01:00', $nextItems->firstWhere('title', 'Tugas Malam')['end']);
        $this->assertNull($todayItems->firstWhere('title', 'Sudah Beres'));

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Laporan PWBF')
            ->assertSee('Tugas');
    }

    public function test_event_form_warns_on_conflict_and_allows_force_save(): void
    {
        $user = User::factory()->create();
        $course = $this->makeCourse($user);
        $org = $this->makeOrg($user);
        $day = CarbonImmutable::tomorrow();

        $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => $day->dayOfWeekIso,
            'start_time' => '08:00',
            'end_time' => '10:00',
        ]);

        $payload = [
            'organization_id' => $org->id,
            'title' => 'Rapat BEM',
            'event_date' => $day->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ];

        $this->actingAs($user)->from('/events/create')->post('/events', $payload)
            ->assertRedirect('/events/create')
            ->assertSessionHas('conflicts');
        $this->assertDatabaseCount('events', 0);

        $this->actingAs($user)->post('/events', $payload + ['confirm_conflict' => '1'])
            ->assertRedirect('/events');
        $this->assertDatabaseHas('events', ['title' => 'Rapat BEM']);
    }

    public function test_schedule_form_warns_on_conflict_and_ignores_self_on_update(): void
    {
        $user = User::factory()->create();
        $course = $this->makeCourse($user);
        $schedule = $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '10:00',
        ]);

        // Bentrok dengan jadwal existing.
        $this->actingAs($user)->from('/schedules/create')->post('/schedules', [
            'course_id' => $course->id,
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '11:00',
        ])->assertRedirect('/schedules/create')->assertSessionHas('conflicts');

        // Bersebelahan (10:00-12:00) tidak bentrok.
        $this->actingAs($user)->post('/schedules', [
            'course_id' => $course->id,
            'day_of_week' => 1,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ])->assertRedirect('/schedules');

        // Edit diri sendiri tidak memicu peringatan bentrok.
        $this->actingAs($user)->put("/schedules/{$schedule->id}", [
            'course_id' => $course->id,
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '09:30',
        ])->assertRedirect('/schedules');
    }

    public function test_task_form_warns_when_work_block_conflicts_with_schedule(): void
    {
        $user = User::factory()->create();
        $course = $this->makeCourse($user);
        $day = CarbonImmutable::tomorrow();

        $user->classSchedules()->create([
            'course_id' => $course->id,
            'day_of_week' => $day->dayOfWeekIso,
            'start_time' => '08:00',
            'end_time' => '10:00',
        ]);

        $payload = [
            'title' => 'Quiz Prep',
            'deadline_at' => $day->setTime(10, 0)->format('Y-m-d H:i:s'),
            'est_minutes' => 90,
            'priority' => 'tinggi',
            'status' => 'belum',
        ];

        $this->actingAs($user)->from('/tasks/create')->post('/tasks', $payload)
            ->assertRedirect('/tasks/create')
            ->assertSessionHas('conflicts');

        $this->actingAs($user)->post('/tasks', $payload + ['confirm_conflict' => '1'])
            ->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['title' => 'Quiz Prep']);
    }
}
