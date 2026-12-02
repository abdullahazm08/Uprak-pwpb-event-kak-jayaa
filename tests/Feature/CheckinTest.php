<?php

use App\Enums\RegistrationStatus;
use App\Models\EventRegistration;
use App\Models\User;

it('marks a confirmed participant as attended', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->confirmed()->create();

    $this->actingAs($admin)
        ->get(route('admin.checkin.show', $registration))
        ->assertOk()
        ->assertSee($registration->user->name);

    $this->actingAs($admin)
        ->post(route('admin.checkin.store', $registration))
        ->assertRedirect(route('admin.checkin.show', $registration));

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::Attended)
        ->and($registration->attended_at)->not->toBeNull()
        ->and($registration->checked_in_by)->toBe($admin->id);
});

it('does not allow checking in a participant twice', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->attended()->create();

    $this->actingAs($admin)
        ->post(route('admin.checkin.store', $registration))
        ->assertRedirect(route('admin.checkin.show', $registration));

    expect($registration->fresh()->status)->toBe(RegistrationStatus::Attended);
});

it('does not check in a participant whose payment is not confirmed', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->pendingVerification()->create();

    $this->actingAs($admin)
        ->post(route('admin.checkin.store', $registration))
        ->assertSessionHasErrors('checkin');

    expect($registration->fresh()->status)->toBe(RegistrationStatus::PendingVerification);
});

it('protects the check-in page with admin authorization', function () {
    $registration = EventRegistration::factory()->confirmed()->create();

    $this->get(route('admin.checkin.show', $registration))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('admin.checkin.show', $registration))
        ->assertForbidden();
});

it('looks up a registration from a pasted check-in url', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->confirmed()->create();

    $this->actingAs($admin)
        ->get(route('admin.checkin.lookup', ['code' => $registration->checkinUrl()]))
        ->assertRedirect(route('admin.checkin.show', $registration));
});

it('looks up a registration from a manual code', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->confirmed()->create();

    $this->actingAs($admin)
        ->get(route('admin.checkin.lookup', ['code' => $registration->registration_code]))
        ->assertRedirect(route('admin.checkin.show', $registration));
});

it('shows an error when a manual check-in code is unknown', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.checkin.lookup', ['code' => 'kode-tidak-ada']))
        ->assertSessionHasErrors('code');
});
