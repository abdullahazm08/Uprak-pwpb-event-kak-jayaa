<?php

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;

it('renders the public home, catalogue, and event detail pages', function () {
    $event = Event::factory()->create();

    $this->get(route('home'))->assertOk();
    $this->get(route('events.index'))->assertOk()->assertSee($event->title);
    $this->get(route('events.show', $event))->assertOk()->assertSee($event->title);
});

it('hides draft events from the public but shows them to admins', function () {
    $draft = Event::factory()->draft()->create();

    $this->get(route('events.show', $draft))->assertNotFound();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('events.show', $draft))
        ->assertOk();
});

it('renders a participant registration page', function () {
    $user = User::factory()->create();
    $registration = EventRegistration::factory()->create([
        'user_id' => $user->id,
        'payment_due_at' => now()->addDay(),
    ]);

    $this->actingAs($user)
        ->get(route('registrations.index'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('registrations.show', $registration))
        ->assertOk()
        ->assertSee($registration->event->title);

    $this->actingAs($user)
        ->get(route('events.show', $registration->event))
        ->assertOk()
        ->assertSee($registration->status->label());
});

it('renders the confirmed registration page with its check-in qr', function () {
    $user = User::factory()->create();
    $registration = EventRegistration::factory()->confirmed()->create([
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('registrations.show', $registration))
        ->assertOk()
        ->assertSee('data:image/png;base64', false);
});

it('renders the admin event and registration pages', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create();
    $registration = EventRegistration::factory()->pendingVerification()->create([
        'event_id' => $event->id,
    ]);

    $this->actingAs($admin);

    $this->get(route('admin.events.index'))->assertOk();
    $this->get(route('admin.events.create'))->assertOk();
    $this->get(route('admin.events.edit', $event))->assertOk();
    $this->get(route('admin.registrations.index'))->assertOk();
    $this->get(route('admin.registrations.show', $registration))->assertOk();
    $this->get(route('admin.checkin.scanner'))->assertOk();
    $this->get(route('admin.checkin.show', $registration))->assertOk();
});
