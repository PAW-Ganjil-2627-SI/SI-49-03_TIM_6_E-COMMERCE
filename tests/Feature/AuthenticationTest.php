<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin2',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin2'),
        ]);
        $admin->role = 'admin';
        $admin->save();

        $this->post('/login', [
            'username' => 'admin2',
            'password' => 'admin2',
        ])->assertRedirect('/produk');

        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_authenticated_admin_redirects_from_login_to_the_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $this->actingAs($admin)
            ->followingRedirects()
            ->get('/')
            ->assertOk();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $this->post('/login', [
            'username' => 'admin2',
            'password' => 'incorrect',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_for_the_admin_pages(): void
    {
        $this->get('/layanan')->assertRedirect('/login');
        $this->get('/layanan/create')->assertRedirect('/login');
    }

    public function test_non_admin_user_cannot_access_admin_pages_or_api(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/layanan')->assertForbidden();
        $this->getJson('/api/layanan')->assertForbidden();
    }

    public function test_regular_user_can_only_view_the_product_catalog(): void
    {
        $user = User::factory()->create();
        $user->role = 'user';
        $user->save();

        $this->actingAs($user);

        $this->get('/produk')->assertOk();
        $this->get('/produk/create')->assertForbidden();
        $this->get('/layanan')->assertForbidden();
        $this->get('/e-commers')->assertForbidden();
        $this->get('/alamat')->assertForbidden();
    }

    public function test_api_requires_an_authenticated_admin(): void
    {
        $this->getJson('/api/layanan')->assertUnauthorized();
    }
}