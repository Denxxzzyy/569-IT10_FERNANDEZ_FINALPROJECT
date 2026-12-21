<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'grade' => fake()->randomFloat(2, 75, 100),
            'graded_on' => today(),
            'remarks' => 'Passed',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Grade $grade): void {
            $grade->student->subjects()->syncWithoutDetaching([$grade->subject_id]);
        });
    }
}
