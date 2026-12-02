<?php

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;

function validEventPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Test Run 2026',
        'sport_type' => 'Lari',
        'description' => 'Event lari uji coba untuk pengujian aplikasi.',
        'location' => 'Jakarta',
        'start_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        'end_at' => now()->addWeek()->addHours(3)->format('Y-m-d\TH:i'),
        'quota' => 100,
        'price' => 50000,
        'bank_name' => 'BCA',
        'bank_account_number' => '1234567890',
        'bank_account_holder' => 'Panitia SportEvent',
        'payment_instructions' => 'Transfer sesuai nominal.',
        'status' => EventStatus::Published->value,
    ], $overrides);
}

it('allows an admin to create an event', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.events.store'), validEventPayload())
        ->assertRedirect(route('admin.events.index'));

    $event = Event::query()->sole();

    expect($event->title)->toBe('Test Run 2026')
        ->and($event->slug)->toBe('test-run-2026')
        ->and($event->created_by)->toBe($admin->id)
        ->and($event->price)->toBe(50000)
        ->and($event->status)->toBe(EventStatus::Published);
});

it('requires bank details for a paid event', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.events.store'), validEventPayload([
            'bank_name' => '',
            'bank_account_number' => '',
            'bank_account_holder' => '',
        ]))
        ->assertSessionHasErrors(['bank_name', 'bank_account_number', 'bank_account_holder']);

    expect(Event::query()->count())->toBe(0);
});

it('updates an event without changing its slug', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create(['title' => 'Nama Lama', 'slug' => 'nama-lama']);

    $this->actingAs($admin)
        ->put(route('admin.events.update', $event), validEventPayload(['title' => 'Nama Baru']))
        ->assertRedirect(route('admin.events.index'));

    $event->refresh();

    expect($event->title)->toBe('Nama Baru')
        ->and($event->slug)->toBe('nama-lama');
});

it('does not allow deleting an event with active registrations', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create();

    EventRegistration::factory()->confirmed()->create(['event_id' => $event->id]);

    $this->actingAs($admin)
        ->delete(route('admin.events.destroy', $event))
        ->assertSessionHasErrors('event');

    expect(Event::query()->whereKey($event->id)->exists())->toBeTrue();
});
