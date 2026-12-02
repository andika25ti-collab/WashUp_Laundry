<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_username_and_password_fields(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke dashboard')
            ->assertSee('name="username"', false)
            ->assertSee('name="password"', false)
            ->assertSee('Daftar di sini');
    }

    public function test_admin_can_log_in_and_open_the_dashboard(): void
    {
        $admin = $this->createUser('admin');

        $this->post(route('login.store'), [
            'username' => $admin->username,
            'password' => 'WashUpTestPass!2026',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee($admin->name)
            ->assertSee('admin-dashboard.css')
            ->assertSee('Ringkasan operasional WashUp')
            ->assertSee('Perjalanan laundry')
            ->assertSee('laundry-machines.jpg')
            ->assertSee('Belum ada pesanan untuk ditampilkan');
    }

    public function test_authenticated_users_are_redirected_to_their_own_dashboard_from_login(): void
    {
        foreach ([
            'admin' => 'admin.dashboard',
            'user' => 'user.dashboard',
            'courier' => 'courier.dashboard',
        ] as $role => $dashboardRoute) {
            $this->actingAs($this->createUser($role))
                ->get(route('login'))
                ->assertRedirect(route($dashboardRoute));
        }
    }

    public function test_invalid_password_does_not_authenticate_user(): void
    {
        $admin = $this->createUser('admin');

        $this->post(route('login.store'), [
            'username' => $admin->username,
            'password' => 'incorrect-password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['username' => 'Username atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_customer_can_log_in_and_open_their_dashboard(): void
    {
        $user = $this->createUser('user');

        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'WashUpTestPass!2026',
        ])
            ->assertRedirect(route('user.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('user-dashboard.css')
            ->assertSee(route('user.dashboard').'#pesan', false)
            ->assertSee('id="booking-form"', false)
            ->assertSee('WASHUP / PESANAN')
            ->assertSee('name="pickup_method"', false)
            ->assertSee('name="service"', false)
            ->assertSee('washup/js/booking.js')
            ->assertDontSee(route('landing').'#pesan', false)
            ->assertSee('Belum ada pesanan.');
    }

    public function test_customer_dashboard_assets_use_the_dev_tunnels_https_url(): void
    {
        $host = 'washup-8000.asse.devtunnels.ms';

        $this->actingAs($this->createUser('user'))
            ->withServerVariables([
                'HTTP_HOST' => '127.0.0.1:8000',
                'REMOTE_ADDR' => '127.0.0.1',
                'HTTP_X_FORWARDED_HOST' => $host,
                'HTTP_X_FORWARDED_PROTO' => 'https',
            ])
            ->get('/user/dashboard')
            ->assertOk()
            ->assertSee('href="https://'.$host.'/washup/css/user-dashboard.css"', false)
            ->assertSee('src="https://'.$host.'/washup/js/booking.js"', false);
    }

    public function test_courier_can_log_in_and_open_their_dashboard(): void
    {
        $courier = $this->createUser('courier');

        $this->post(route('login.store'), [
            'username' => $courier->username,
            'password' => 'WashUpTestPass!2026',
        ])
            ->assertRedirect(route('courier.dashboard'));

        $this->assertAuthenticatedAs($courier);

        $this->get(route('courier.dashboard'))
            ->assertOk()
            ->assertSee('RUANG KURIR')
            ->assertSee($courier->name)
            ->assertSee('Belum ada tugas untuk ditampilkan');
    }

    public function test_customer_registration_creates_a_customer_account_only(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun')
            ->assertSee('name="password_confirmation"', false);

        $this->post(route('register.store'), [
            'name' => 'New Customer',
            'username' => 'new-customer',
            'email' => 'new-customer@example.test',
            'password' => 'CustomerPass!2026',
            'password_confirmation' => 'CustomerPass!2026',
            'role' => 'admin',
            'is_admin' => true,
        ])
            ->assertRedirect(route('user.dashboard'));

        $customer = User::query()->where('username', 'new-customer')->firstOrFail();

        $this->assertAuthenticatedAs($customer);
        $this->assertSame('user', $customer->role);
        $this->assertFalse($customer->is_admin);
        $this->assertTrue(Hash::check('CustomerPass!2026', $customer->password));
    }

    public function test_each_role_is_forbidden_from_the_other_dashboards(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('user');
        $courier = $this->createUser('courier');

        $this->actingAs($admin)->get(route('user.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('courier.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('courier.dashboard'))->assertForbidden();
        $this->actingAs($courier)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($courier)->get(route('user.dashboard'))->assertForbidden();
    }

    public function test_login_is_throttled_after_five_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'username' => 'unknown-admin',
                'password' => 'incorrect-password',
            ])->assertRedirect(route('login'));
        }

        $this->post(route('login.store'), [
            'username' => 'unknown-admin',
            'password' => 'incorrect-password',
        ])->assertStatus(429);
    }

    public function test_admin_can_log_out(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }

    private function createUser(string $role): User
    {
        $accounts = [
            'admin' => ['WashUp Admin', 'admin', 'admin@example.test'],
            'user' => ['WashUp Customer', 'customer', 'customer@example.test'],
            'courier' => ['WashUp Courier', 'courier', 'courier@example.test'],
        ];
        [$name, $username, $email] = $accounts[$role];

        return User::query()->create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => 'WashUpTestPass!2026',
            'is_admin' => $role === 'admin',
            'role' => $role,
        ]);
    }
}
