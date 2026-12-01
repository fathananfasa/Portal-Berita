<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BreezeScaffoldingTest extends TestCase
{
    public function test_breeze_auth_routes_are_installed(): void
    {
        $this->assertTrue(Route::has('login'));
        $this->assertTrue(Route::has('register'));
        $this->get('/register')->assertOk();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
