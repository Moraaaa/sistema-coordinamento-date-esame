<?php

namespace Tests\Feature;

use Tests\TestCase;

class AccessTest extends TestCase
{
    public function test_login_page_is_available(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }
}
