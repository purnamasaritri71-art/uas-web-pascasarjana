<?php

namespace Database\Factories;

use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seminar>
 */
class SeminarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(3),
            'speaker' => fake()->name(),
            'degree_level' => fake()->randomElement([Seminar::LEVEL_S2, Seminar::LEVEL_S3, Seminar::LEVEL_UMUM]),
            'event_date' => fake()->dateTimeBetween('now', '+3 months'),
            'location' => fake()->city(),
            'poster' => null,
            'summary' => fake()->paragraph(),
            'user_id' => User::factory(),
        ];
    }

    public function s2(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree_level' => Seminar::LEVEL_S2,
        ]);
    }

    public function s3(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree_level' => Seminar::LEVEL_S3,
        ]);
    }

    public function umum(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree_level' => Seminar::LEVEL_UMUM,
        ]);
    }
}
