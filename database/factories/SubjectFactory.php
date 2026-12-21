<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('IT###'),
            'name' => fake()->words(3, true),
            'units' => 3,
            'semester' => 'First Semester',
            'description' => fake()->sentence(),
        ];
    }
}
