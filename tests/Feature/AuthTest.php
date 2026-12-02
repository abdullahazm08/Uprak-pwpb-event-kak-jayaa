<?php

use App\Enums\UserRole;
use App\Models\User;

it('renders the login and register pages for guests', function () {
    $this->get(route('login'))->assertOk();
    $this->get(route('register'))->assertOk();
});

it('redirects guests to the login page when they open their registrations', function () {
    $this->get(route('registrations.index'))->assertRedirect(route('login'));
});

it('logs a participant in and redirects to their registrations', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('registrations.index'));

    $this->assertAuthenticatedAs($user);
});

it('logs an admin in and redirects to event management', function () {
    $admin = User::factory()->admin()->create(['password' => 'password']);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.events.index'));

    $this->assertAuthenticatedAs($admin);
});

it('rejects invalid login credentials', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'kata-sandi-salah',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('registers a new participant account', function () {
    $this->post(route('register.store'), [
        'name' => 'Peserta Baru',
        'email' => 'peserta@sportevent.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('registrations.index'));

    $user = User::query()->where('email', 'peserta@sportevent.test')->sole();

    expect($user->name)->toBe('Peserta Baru')
        ->and($user->role)->toBe(UserRole::User);

    $this->assertAuthenticatedAs($user);
});

it('never creates an admin account through the public registration form', function () {
    $this->post(route('register.store'), [
        'name' => 'Penyusup',
        'email' => 'penyusup@sportevent.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => UserRole::Admin->value,
    ])->assertRedirect();

    expect(User::query()->where('email', 'penyusup@sportevent.test')->sole()->role)
        ->toBe(UserRole::User);
});

it('logs a user out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
