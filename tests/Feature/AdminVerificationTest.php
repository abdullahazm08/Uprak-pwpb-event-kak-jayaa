<?php

use App\Enums\RegistrationStatus;
use App\Mail\RegistrationConfirmed;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('forbids non admin users from accessing admin pages', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.registrations.index'))
        ->assertForbidden();
});

it('approves a registration and emails the check-in qr', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $event = Event::factory()->create(['price' => 50000]);
    $registration = EventRegistration::factory()->pendingVerification()->create([
        'event_id' => $event->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.registrations.approve', $registration))
        ->assertRedirect(route('admin.registrations.show', $registration));

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::Confirmed)
        ->and($registration->payment_verified_by)->toBe($admin->id)
        ->and($registration->payment_verified_at)->not->toBeNull()
        ->and($registration->qr_sent_at)->not->toBeNull();

    Mail::assertSent(RegistrationConfirmed::class, fn (RegistrationConfirmed $mail) => $mail->hasTo($user->email));
});

it('confirms a free event registration without payment verification', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();
    $event = Event::factory()->free()->create();
    $registration = EventRegistration::factory()->pendingConfirmation()->create([
        'event_id' => $event->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.registrations.approve', $registration))
        ->assertRedirect();

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::Confirmed)
        ->and($registration->payment_verified_at)->toBeNull();

    Mail::assertSent(RegistrationConfirmed::class);
});

it('renders the confirmation email with an embedded qr', function () {
    $registration = EventRegistration::factory()->confirmed()->create();

    $html = (new RegistrationConfirmed($registration->load(['event', 'user'])))->render();

    expect($html)->toContain($registration->event->title)
        ->and($html)->toContain('data:image/png;base64');
});

it('resends the check-in qr email for a confirmed registration', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->confirmed()->create();

    $this->actingAs($admin)
        ->post(route('admin.registrations.resend', $registration))
        ->assertRedirect();

    Mail::assertSent(RegistrationConfirmed::class);
});

it('rejects a payment proof and opens a new payment window', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->pendingVerification()->create();

    $this->actingAs($admin)
        ->post(route('admin.registrations.reject', $registration), [
            'payment_note' => 'Nominal transfer tidak sesuai.',
        ])
        ->assertRedirect(route('admin.registrations.show', $registration));

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::PendingPayment)
        ->and($registration->payment_note)->toBe('Nominal transfer tidak sesuai.')
        ->and($registration->payment_due_at->between(now()->addHours(23), now()->addHours(25)))->toBeTrue();
});

it('requires a reason when rejecting a payment proof', function () {
    $admin = User::factory()->admin()->create();
    $registration = EventRegistration::factory()->pendingVerification()->create();

    $this->actingAs($admin)
        ->post(route('admin.registrations.reject', $registration), ['payment_note' => ''])
        ->assertSessionHasErrors('payment_note');

    expect($registration->fresh()->status)->toBe(RegistrationStatus::PendingVerification);
});

it('cancels a registration and releases the quota', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create(['quota' => 1]);
    $registration = EventRegistration::factory()->confirmed()->create(['event_id' => $event->id]);

    $this->actingAs(User::factory()->create())
        ->post(route('registrations.store', $event))
        ->assertSessionHasErrors('event');

    $this->actingAs($admin)
        ->post(route('admin.registrations.cancel', $registration), [
            'cancellation_note' => 'Peserta mengundurkan diri.',
        ])
        ->assertRedirect(route('admin.registrations.show', $registration));

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::Cancelled)
        ->and($registration->cancellation_reason)->toBe(EventRegistration::CANCELLATION_ADMIN)
        ->and($registration->cancelled_at)->not->toBeNull();

    $newUser = User::factory()->create();

    $this->actingAs($newUser)
        ->post(route('registrations.store', $event))
        ->assertRedirect();

    expect(EventRegistration::query()->where('user_id', $newUser->id)->exists())->toBeTrue();
});
