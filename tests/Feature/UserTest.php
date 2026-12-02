<?php

namespace Tests\Feature;

use App\Http\Middleware\SetBusinessPermissionTeam;
use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_business_owner_gets_all_permissions_only_for_their_business(): void
    {
        $business = Business::factory()->create();
        $otherBusiness = Business::factory()->create();

        Permission::create([
            'name' => 'Create:Product',
            'guard_name' => 'web',
        ]);
        Permission::create([
            'name' => 'Delete:Product',
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create([
            'business_id' => $business->getKey(),
        ]);

        $user->assignBusinessOwnerRole();

        $this->assertDatabaseHas('model_has_roles', [
            'business_id' => $business->getKey(),
            'model_id' => $user->getKey(),
            'model_type' => User::class,
        ]);

        Route::get('/business-owner-permission-check', fn () => response()->json([
            'allowed' => auth()->user()->can('Create:Product'),
        ]))->middleware(SetBusinessPermissionTeam::class);

        setPermissionsTeamId(null);

        $this->actingAs($user)
            ->getJson('/business-owner-permission-check')
            ->assertJsonPath('allowed', true);

        setPermissionsTeamId($otherBusiness->getKey());
        $user->unsetRelation('roles')->unsetRelation('permissions');

        $this->assertFalse($user->can('Delete:Product'));
        setPermissionsTeamId(null);
    }
}
