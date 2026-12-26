<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(3),
            'degree' => fake()->randomElement([StudyProgram::DEGREE_S2, StudyProgram::DEGREE_S3]),
            'accreditation' => fake()->randomElement(['A', 'B', 'Unggul']),
            'summary' => fake()->paragraph(),
            'requirements' => fake()->paragraph(),
            'image' => null,
            'user_id' => User::factory(),
        ];
    }

    public function s2(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree' => StudyProgram::DEGREE_S2,
        ]);
    }

    public function s3(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree' => StudyProgram::DEGREE_S3,
        ]);
    }
}
