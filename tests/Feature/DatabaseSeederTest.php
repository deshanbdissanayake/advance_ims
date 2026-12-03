<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_pages_load_without_external_services(): void
    {
        Http::preventStrayRequests();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@lanmic.com')->firstOrFail());

        foreach (['/home', '/requisitions', '/returns'] as $path) {
            $this->get($path)->assertOk();
        }

        Http::assertNothingSent();
    }

    public function test_seeding_after_migrations_can_be_repeated_without_resetting_passwords(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@lanmic.com')->firstOrFail();
        $admin->update(['password' => 'changed-password']);
        $permissionCount = $admin->permissions()->count();

        $this->seed();

        $admin->refresh();
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('roles', 3);
        $this->assertSame(1, $admin->roles()->count());
        $this->assertSame($permissionCount, $admin->permissions()->count());
        $this->assertTrue($admin->hasPermission('full-access'));
        $this->assertTrue(Hash::check('changed-password', $admin->password));
    }
}
