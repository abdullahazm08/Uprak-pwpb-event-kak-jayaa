<?php

use App\Enums\RegistrationStatus;
use App\Models\EventRegistration;

it('cancels pending payments whose deadline has passed', function () {
    $expired = EventRegistration::factory()->create([
        'status' => RegistrationStatus::PendingPayment,
        'payment_due_at' => now()->subMinute(),
    ]);
    $future = EventRegistration::factory()->create([
        'status' => RegistrationStatus::PendingPayment,
        'payment_due_at' => now()->addHour(),
    ]);
    $verification = EventRegistration::factory()->pendingVerification()->create([
        'payment_due_at' => now()->subHour(),
    ]);

    $this->artisan('registrations:cancel-expired')->assertExitCode(0);

    $expired->refresh();
    $future->refresh();
    $verification->refresh();

    expect($expired->status)->toBe(RegistrationStatus::Cancelled)
        ->and($expired->cancellation_reason)->toBe(EventRegistration::CANCELLATION_PAYMENT_TIMEOUT)
        ->and($expired->cancelled_at)->not->toBeNull()
        ->and($future->status)->toBe(RegistrationStatus::PendingPayment)
        ->and($verification->status)->toBe(RegistrationStatus::PendingVerification);
});
