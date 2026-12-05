<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_home(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke akunmu');
        $response->assertSee('name="login"', false);
        $response->assertSee('name="password"', false);
    }

    public function test_guest_cannot_access_biodata_pages(): void
    {
        $this->get('/biodata')->assertRedirect(route('login'));
        $this->get('/biodata/create')->assertRedirect(route('login'));
        $this->get('/biodata/1')->assertRedirect(route('login'));
        $this->get('/biodata/1/edit')->assertRedirect(route('login'));
    }
}
