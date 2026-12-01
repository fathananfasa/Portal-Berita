<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_user_is_reader_and_admin_factory_is_admin(): void
    {
        $this->assertFalse(User::factory()->create()->isAdmin());
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
    }

    public function test_create_admin_command_sets_hashed_password_and_admin_role(): void
    {
        $this->artisan('portal:create-admin', ['email' => 'admin@portal.test', '--name' => 'Admin'])
            ->expectsQuestion('Password', 'rahasia123')
            ->assertSuccessful();

        $admin = User::where('email', 'admin@portal.test')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('rahasia123', $admin->password));
    }

    public function test_admin_middleware_blocks_reader(): void
    {
        Route::middleware('admin')->get('/__admin_probe', fn () => 'ok')->name('__admin_probe');

        $this->actingAs(User::factory()->create())->get('/__admin_probe')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/__admin_probe')->assertOk();
    }
}
