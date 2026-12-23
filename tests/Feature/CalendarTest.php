<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/calendar')->assertRedirect('/login');
    }

    public function test_weekly_calendar_shows_three_types_filters_and_keeps_conflicts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $monday = CarbonImmutable::parse('2026-12-21'); // Senin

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
            'end_time' => '10:00',
        ]);

        $org = $user->organizations()->create(['name' => 'BEM', 'color' => '#10B981']);
        $user->events()->create([
            'organization_id' => $org->id,
            'title' => 'Rapat BEM',
            'event_date' => $monday->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);
        $user->events()->create([
            'organization_id' => $org->id,
            'title' => 'Agenda Minggu Depan',
            'event_date' => $monday->addWeek()->toDateString(),
            'start_time' => '13:00',
            'end_time' => '14:00',
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laporan PWBF',
            'deadline_at' => $monday->addDay()->setTime(15, 0),
            'est_minutes' => 60,
            'status' => 'belum',
        ]);

        // Milik user lain tidak boleh tampil.
        $otherOrg = $other->organizations()->create(['name' => 'Lain', 'color' => '#000000']);
        $other->events()->create([
            'organization_id' => $otherOrg->id,
            'title' => 'Rahasia Orang Lain',
            'event_date' => $monday->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        // Pilih hari Rabu di minggu yang sama -> tetap snap ke Senin-Minggu.
        $this->actingAs($user)->get('/calendar?week=2026-12-23')
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('Rapat BEM')
            ->assertSee('Laporan PWBF')
            ->assertSee('Bentrok: Rapat BEM')
            ->assertDontSee('Agenda Minggu Depan')
            ->assertDontSee('Rahasia Orang Lain');

        // Filter kuliah tetap mempertahankan status bentrok dengan Rapat BEM.
        $this->actingAs($user)->get('/calendar?week=2026-12-21&type=kuliah')
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('Bentrok: Rapat BEM')
            ->assertDontSee('Laporan PWBF');

        // Minggu depan menampilkan agenda minggu depan.
        $this->actingAs($user)->get('/calendar?week=2026-12-28')
            ->assertOk()
            ->assertSee('Agenda Minggu Depan');

        // Parameter week tidak valid tidak membuat crash.
        $this->actingAs($user)->get('/calendar?week=bukan-tanggal&type=aneh')
            ->assertOk();
    }
}
