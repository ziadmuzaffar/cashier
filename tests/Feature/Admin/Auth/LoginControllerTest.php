<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can see login page', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertSee('تسجيل الدخول');
    $response->assertSee('الكاشير الذكي');
});

test('authenticated user is redirected to dashboard when visiting login page', function () {
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($user)->get(route('login'));

    $response->assertRedirect(route('admin.dashboard'));
});

test('guest is redirected to login page when accessing protected routes', function () {
    $response = $this->get(route('admin.dashboard'));

    $response->assertRedirect(route('login'));
});

test('user can login with valid credentials', function () {
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post(route('login'), [
        'email' => 'admin@test.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('user cannot login with invalid credentials', function () {
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post(route('login'), [
        'email' => 'admin@test.com',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('authenticated user can logout', function () {
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($user)->post(route('admin.logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});
