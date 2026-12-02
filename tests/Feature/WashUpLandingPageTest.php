<?php

namespace Tests\Feature;

use Tests\TestCase;

class WashUpLandingPageTest extends TestCase
{
    public function test_homepage_displays_the_washup_laundry_site_and_assets(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('WashUp')
            ->assertSee('Laundry beres.')
            ->assertSee('Atur penjemputan')
            ->assertSee('washup/css/style.css')
            ->assertSee('washup/js/script.js')
            ->assertSee('washup/js/booking.js')
            ->assertSee('mobile-login')
            ->assertSee('id="menu-toggle-state"', false)
            ->assertSee('HARGA YANG MUDAH DIPAHAMI')
            ->assertSee('WASHUP / PICKUP')
            ->assertSee('Login')
            ->assertSee(route('login'));
    }

    public function test_dev_tunnel_forwarded_https_is_used_for_page_assets(): void
    {
        $host = 'washup-8000.asse.devtunnels.ms';

        $this->withServerVariables([
            'HTTP_HOST' => '127.0.0.1:8000',
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_X_FORWARDED_HOST' => $host,
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/')
            ->assertOk()
            ->assertSee('href="https://'.$host.'/washup/css/style.css"', false)
            ->assertSee('src="https://'.$host.'/washup/images/laundry-basket.jpg"', false)
            ->assertSee('href="https://'.$host.'/login"', false);
    }

    public function test_admin_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_old_cv_customer_question_and_admin_pages_are_not_available(): void
    {
        $this->get('/home')->assertNotFound();
        $this->get('/cv/1')->assertNotFound();
        $this->get('/pelanggan')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
    }
}
