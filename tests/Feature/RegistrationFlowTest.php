<?php

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('lists only published upcoming events in the public catalogue', function () {
    $published = Event::factory()->create(['title' => 'Event Publik']);
    $draft = Event::factory()->draft()->create(['title' => 'Event Draft']);
    $past = Event::factory()->create(['title' => 'Event Lampau', 'start_at' => now()->subDay()]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title)
        ->assertDontSee($past->title);
});

it('registers a user for a paid event with a 24 hour payment deadline', function () {
    $event = Event::factory()->create(['price' => 75000, 'quota' => 10]);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('registrations.store', $event));

    $registration = EventRegistration::query()->sole();

    $response->assertRedirect(route('registrations.show', $registration));

    expect($registration->user_id)->toBe($user->id)
        ->and($registration->event_id)->toBe($event->id)
        ->and($registration->status)->toBe(RegistrationStatus::PendingPayment)
        ->and($registration->payment_due_at->between(now()->addHours(23), now()->addHours(25)))->toBeTrue();
});

it('registers a user for a free event and waits for admin confirmation', function () {
    $event = Event::factory()->free()->create(['quota' => 10]);
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('registrations.store', $event))
        ->assertRedirect();

    $registration = EventRegistration::query()->sole();

    expect($registration->status)->toBe(RegistrationStatus::PendingConfirmation)
        ->and($registration->payment_due_at)->toBeNull();
});

it('rejects registration when the event quota is full', function () {
    $event = Event::factory()->create(['quota' => 1]);
    EventRegistration::factory()->confirmed()->create(['event_id' => $event->id]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('registrations.store', $event))
        ->assertSessionHasErrors('event');

    expect(EventRegistration::query()->where('user_id', $user->id)->exists())->toBeFalse();
});

it('prevents a user from registering twice for the same event', function () {
    $event = Event::factory()->create(['quota' => 10]);
    $user = User::factory()->create();

    EventRegistration::factory()->create(['event_id' => $event->id, 'user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('registrations.store', $event))
        ->assertSessionHasErrors('event');

    expect(EventRegistration::query()->count())->toBe(1);
});

it('allows a cancelled participant to register again for the same event', function () {
    $event = Event::factory()->create(['quota' => 10]);
    $user = User::factory()->create();

    EventRegistration::factory()->cancelled()->create(['event_id' => $event->id, 'user_id' => $user->id]);

    $this->actingAs($user)->post(route('registrations.store', $event))->assertRedirect();

    expect(EventRegistration::query()->where('user_id', $user->id)->count())->toBe(2);
});

it('stores a payment proof and moves the registration to verification', function () {
    Storage::fake('local');

    $event = Event::factory()->create(['price' => 50000]);
    $user = User::factory()->create();
    $registration = EventRegistration::factory()->create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'payment_due_at' => now()->addHour(),
    ]);

    $this->actingAs($user)
        ->post(route('registrations.proof.upload', $registration), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])
        ->assertRedirect(route('registrations.show', $registration));

    $registration->refresh();

    expect($registration->status)->toBe(RegistrationStatus::PendingVerification)
        ->and($registration->payment_uploaded_at)->not->toBeNull()
        ->and($registration->payment_proof_path)->not->toBeNull();

    Storage::disk('local')->assertExists($registration->payment_proof_path);
});

it('does not allow a user to upload proof for another participant registration', function () {
    Storage::fake('local');

    $event = Event::factory()->create(['price' => 50000]);
    $registration = EventRegistration::factory()->create([
        'event_id' => $event->id,
        'payment_due_at' => now()->addHour(),
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('registrations.proof.upload', $registration), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])
        ->assertForbidden();
});
