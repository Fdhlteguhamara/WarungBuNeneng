<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'cashier', bool $isActive = true, string $email = 'user@test.com'): User
    {
        return User::create([
            'name' => 'Pengguna ' . ucfirst($role),
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => $isActive,
        ]);
    }

    public function test_login_page_is_rendered_for_guests(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Warung Bu Neneng');
        $response->assertSee('Masuk ke Sistem');
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect('/');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $this->createUser('admin', true, 'admin@warungku.local');

        $response = $this->post(route('login.post'), [
            'email' => 'admin@warungku.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $this->createUser('admin', true, 'admin@warungku.local');

        $response = $this->post(route('login.post'), [
            'email' => 'admin@warungku.local',
            'password' => 'salah-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->createUser('cashier', false, 'nonaktif@warungku.local');

        $response = $this->post(route('login.post'), [
            'email' => 'nonaktif@warungku.local',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('sales.index'))->assertRedirect(route('login'));
        $this->get(route('products.index'))->assertRedirect(route('login'));
        $this->get(route('purchases.index'))->assertRedirect(route('login'));
        $this->get(route('stock_movements.index'))->assertRedirect(route('login'));
        $this->get(route('expenses.index'))->assertRedirect(route('login'));
        $this->get(route('owner_fund_transactions.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_cashier_can_access_sales_and_products_catalog(): void
    {
        $cashier = $this->createUser('cashier');

        $this->actingAs($cashier)->get('/')->assertOk();
        $this->actingAs($cashier)->get(route('sales.index'))->assertOk();
        $this->actingAs($cashier)->get(route('products.index'))->assertOk();
    }

    public function test_cashier_cannot_access_admin_only_routes(): void
    {
        $cashier = $this->createUser('cashier');

        $this->actingAs($cashier)->get(route('purchases.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('stock_movements.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('products.create'))->assertForbidden();
        $this->actingAs($cashier)->get(route('expenses.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('owner_fund_transactions.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('reports.index'))->assertForbidden();
    }

    public function test_admin_can_access_all_modules(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->get('/')->assertOk();
        $this->actingAs($admin)->get(route('sales.index'))->assertOk();
        $this->actingAs($admin)->get(route('products.index'))->assertOk();
        $this->actingAs($admin)->get(route('products.create'))->assertOk();
        $this->actingAs($admin)->get(route('purchases.index'))->assertOk();
        $this->actingAs($admin)->get(route('stock_movements.index'))->assertOk();
    }
}
