<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleOAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_google_user_becomes_reader(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'g-1', 'email' => 'baru@gmail.com', 'name' => 'Baru',
        ]));

        $this->get(route('google.callback'))->assertRedirect(route('home'));

        $user = User::where('email', 'baru@gmail.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
        $this->assertSame('g-1', $user->google_id);
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_login_does_not_merge_without_password_verification(): void
    {
        $existing = User::factory()->create(['email' => 'sama@gmail.com', 'password' => Hash::make('rahasia123')]);
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama',
        ]));

        $this->get(route('google.callback'))->assertRedirect(route('google.verify'));
        $this->assertGuest();
        $this->assertNull($existing->fresh()->google_id);
    }

    public function test_correct_password_links_google_account(): void
    {
        $existing = User::factory()->create(['email' => 'sama@gmail.com', 'password' => Hash::make('rahasia123')]);
        session(['google_pending' => ['google_id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama']]);

        $this->post(route('google.verify.store'), ['password' => 'rahasia123'])->assertRedirect(route('home'));
        $this->assertSame('g-2', $existing->fresh()->google_id);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_admin_cannot_login_with_google(): void
    {
        User::factory()->admin()->create(['email' => 'admin@gmail.com']);
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'g-3', 'email' => 'admin@gmail.com', 'name' => 'Admin',
        ]));

        $this->from(route('login'))->get(route('google.callback'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_has_separate_login_without_google_button(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertDontSee('Lanjut dengan Google');
    }

    public function test_linked_google_user_logs_in_directly(): void
    {
        $existing = User::factory()->create([
            'email' => 'linked@gmail.com',
            'google_id' => 'g-linked',
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'g-linked', 'email' => 'linked@gmail.com', 'name' => 'Linked User',
        ]));

        $this->get(route('google.callback'))->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($existing);
    }

    public function test_wrong_password_does_not_link_google_account(): void
    {
        $existing = User::factory()->create(['email' => 'sama@gmail.com', 'password' => Hash::make('rahasia123')]);
        session(['google_pending' => ['google_id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama']]);

        $this->from(route('google.verify'))
            ->post(route('google.verify.store'), ['password' => 'salah123'])
            ->assertRedirect(route('google.verify'))
            ->assertSessionHasErrors('password');

        $this->assertNull($existing->fresh()->google_id);
        $this->assertGuest();
    }

    public function test_google_verify_view_requires_pending_session(): void
    {
        $this->get(route('google.verify'))->assertRedirect(route('login'));

        session(['google_pending' => ['google_id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama']]);
        $this->get(route('google.verify'))
            ->assertOk()
            ->assertSee('sama@gmail.com');
    }

    public function test_login_and_register_pages_show_google_button(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Lanjut dengan Google');
        $this->get(route('register'))->assertOk()->assertSee('Lanjut dengan Google');
    }

    public function test_admin_can_login_via_admin_login_and_reader_is_rejected(): void
    {
        $reader = User::factory()->create([
            'email' => 'reader@portal.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'reader@portal.test',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $admin = User::factory()->admin()->create([
            'email' => 'admin@portal.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@portal.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_google_redirect_sends_user_to_google(): void
    {
        Socialite::fake('google');

        $response = $this->get(route('google.redirect'));

        $response->assertRedirect();
    }
}
