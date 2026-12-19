<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = ['name' => 'BEM', 'position' => 'Sekretaris', 'color' => '#ff0000'];

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/organizations')->assertRedirect('/login');
    }

    public function test_user_can_create_organization(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/organizations', $this->valid)
            ->assertRedirect('/organizations');

        $this->assertDatabaseHas('organizations', ['user_id' => $user->id, 'name' => 'BEM']);
    }

    public function test_validation_rejects_invalid_color(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/organizations', ['name' => 'BEM', 'color' => 'merah'])
            ->assertSessionHasErrors('color');
    }

    public function test_user_can_update_and_delete_own_organization(): void
    {
        $user = User::factory()->create();
        $org = $user->organizations()->create($this->valid);

        $this->actingAs($user)->put("/organizations/{$org->id}", [...$this->valid, 'name' => 'HMIF'])
            ->assertRedirect('/organizations');
        $this->assertDatabaseHas('organizations', ['id' => $org->id, 'name' => 'HMIF']);

        $this->actingAs($user)->delete("/organizations/{$org->id}");
        $this->assertDatabaseMissing('organizations', ['id' => $org->id]);
    }

    public function test_user_cannot_access_other_users_organization(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $org = $owner->organizations()->create($this->valid);

        $this->actingAs($other)->get("/organizations/{$org->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/organizations/{$org->id}", $this->valid)->assertForbidden();
        $this->actingAs($other)->delete("/organizations/{$org->id}")->assertForbidden();
    }
}
