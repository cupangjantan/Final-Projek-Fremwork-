<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrg(User $user)
    {
        return $user->organizations()->create(['name' => 'BEM', 'color' => '#ff0000']);
    }

    private function payload(int $orgId, array $override = []): array
    {
        return array_merge([
            'organization_id' => $orgId,
            'title'           => 'Rapat Pleno',
            'event_date'      => '2026-12-20',
            'start_time'      => '09:00',
            'end_time'        => '11:00',
            'location'        => 'Ruang Rapat',
            'notes'           => 'Bawa laptop',
        ], $override);
    }

    public function test_user_can_create_event(): void
    {
        $user = User::factory()->create();
        $org = $this->makeOrg($user);

        $this->actingAs($user)->post('/events', $this->payload($org->id))
            ->assertRedirect('/events');

        $this->assertDatabaseHas('events', ['user_id' => $user->id, 'title' => 'Rapat Pleno']);
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $user = User::factory()->create();
        $org = $this->makeOrg($user);

        $this->actingAs($user)
            ->post('/events', $this->payload($org->id, ['start_time' => '11:00', 'end_time' => '09:00']))
            ->assertSessionHasErrors('end_time');

        $this->actingAs($user)
            ->post('/events', $this->payload($org->id, ['start_time' => '09:00', 'end_time' => '09:00']))
            ->assertSessionHasErrors('end_time');
    }

    public function test_cannot_use_other_users_organization(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $org = $this->makeOrg($owner);

        $this->actingAs($other)->post('/events', $this->payload($org->id))
            ->assertSessionHasErrors('organization_id');
    }

    public function test_user_can_update_and_delete_own_event(): void
    {
        $user = User::factory()->create();
        $org = $this->makeOrg($user);
        $event = $user->events()->create($this->payload($org->id));

        $this->actingAs($user)
            ->put("/events/{$event->id}", $this->payload($org->id, ['title' => 'Rapat Evaluasi']))
            ->assertRedirect('/events');
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Rapat Evaluasi']);

        $this->actingAs($user)->delete("/events/{$event->id}");
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_user_cannot_access_other_users_event(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $org = $this->makeOrg($owner);
        $event = $owner->events()->create($this->payload($org->id));

        $this->actingAs($other)->get("/events/{$event->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/events/{$event->id}", $this->payload($org->id))->assertForbidden();
        $this->actingAs($other)->delete("/events/{$event->id}")->assertForbidden();
    }

    public function test_deleting_organization_deletes_its_events(): void
    {
        $user = User::factory()->create();
        $org = $this->makeOrg($user);
        $user->events()->create($this->payload($org->id));

        $org->delete();

        $this->assertDatabaseCount('events', 0);
    }
}
