<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $startAt = now()
            ->addDays(fake()->numberBetween(5, 60))
            ->setTime(fake()->numberBetween(6, 18), fake()->randomElement([0, 30]));

        return [
            'created_by' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'sport_type' => fake()->randomElement(['Lari', 'Futsal', 'Sepeda', 'Bulu Tangkis', 'Basket', 'Renang']),
            'description' => fake()->paragraphs(3, true),
            'location' => fake()->city().' Sports Center',
            'start_at' => $startAt,
            'end_at' => $startAt->copy()->addHours(4),
            'quota' => fake()->numberBetween(16, 200),
            'price' => fake()->randomElement([0, 50000, 75000, 100000, 150000]),
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'SportEvent Indonesia',
            'payment_instructions' => 'Transfer sesuai nominal pendaftaran, lalu unggah bukti transfer pada halaman pendaftaran.',
            'poster_path' => null,
            'status' => EventStatus::Published,
        ];
    }

    /**
     * Indicate that the event is still a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatus::Draft,
        ]);
    }

    /**
     * Indicate that the event is free.
     */
    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => 0,
            'bank_name' => null,
            'bank_account_number' => null,
            'bank_account_holder' => null,
            'payment_instructions' => null,
        ]);
    }
}
