<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EventRegistration>
 */
class EventRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'registration_code' => Str::random(48),
            'status' => RegistrationStatus::PendingPayment,
            'payment_due_at' => now()->addDay(),
            'payment_proof_path' => null,
            'payment_uploaded_at' => null,
            'payment_verified_at' => null,
            'payment_verified_by' => null,
            'payment_note' => null,
            'qr_sent_at' => null,
            'attended_at' => null,
            'checked_in_by' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
            'cancellation_note' => null,
        ];
    }

    public function pendingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RegistrationStatus::PendingVerification,
            'payment_proof_path' => 'payment-proofs/proof.jpg',
            'payment_uploaded_at' => now(),
        ]);
    }

    public function pendingConfirmation(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RegistrationStatus::PendingConfirmation,
            'payment_due_at' => null,
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RegistrationStatus::Confirmed,
            'payment_verified_at' => now(),
            'qr_sent_at' => now(),
        ]);
    }

    public function attended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RegistrationStatus::Attended,
            'payment_verified_at' => now(),
            'qr_sent_at' => now(),
            'attended_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => EventRegistration::CANCELLATION_ADMIN,
        ]);
    }
}
