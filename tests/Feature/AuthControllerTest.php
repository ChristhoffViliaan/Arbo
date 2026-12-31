<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_with_a_username_and_password(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'temporary-admin',
            'password' => 'admin-secret',
        ]);

        $this->post(route('admin.login.submit'), [
            'username' => 'temporary-admin',
            'password' => 'admin-secret',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_is_redirected_to_their_dashboard_after_login(): void
    {
        $customer = User::factory()->create([
            'username' => 'temporary-customer',
            'password' => 'customer-secret',
        ]);

        $this->post(route('admin.login.submit'), [
            'username' => 'temporary-customer',
            'password' => 'customer-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_visitors_can_open_registration_from_the_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'))
            ->assertSee('Create an account');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create your Arbo account');
    }

    public function test_registration_creates_a_customer_and_signs_them_in(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'Arbo Customer',
            'username' => 'arbo-customer',
            'email' => 'customer@example.com',
            'password' => 'customer-secret',
            'password_confirmation' => 'customer-secret',
            'is_admin' => true,
        ])->assertRedirect(route('dashboard'));

        $customer = User::where('username', 'arbo-customer')->firstOrFail();

        $this->assertAuthenticatedAs($customer);
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Arbo Customer',
            'email' => 'customer@example.com',
            'is_admin' => false,
        ]);
        $this->assertTrue(Hash::check('customer-secret', $customer->password));
    }

    public function test_registration_rejects_duplicate_accounts_and_unconfirmed_passwords(): void
    {
        User::factory()->create([
            'username' => 'existing-customer',
            'email' => 'existing@example.com',
        ]);

        $this->from(route('register'))
            ->post(route('register.submit'), [
                'name' => 'Another Customer',
                'username' => 'existing-customer',
                'email' => 'existing@example.com',
                'password' => 'customer-secret',
                'password_confirmation' => 'different-secret',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['username', 'email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }
}
