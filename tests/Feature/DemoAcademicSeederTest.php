<?php

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Database\Seeders\DemoAcademicSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

test('the demo seeder fills all academic sections and preserves existing records when repeated', function () {
    $existing = Student::factory()->create([
        'id_number' => '20000',
        'name' => 'Existing Student',
        'course' => 'BS Information Technology',
        'year_level' => '1st Year',
        'section_code' => '101',
    ]);
    $existingGrade = Grade::factory()->for($existing)->create(['grade' => 82.5]);

    $this->seed(DemoAcademicSeeder::class);

    expect(Student::count())->toBe(2080);
    $groups = Student::query()->selectRaw('course, year_level, section_code, count(*) as total')
        ->groupBy('course', 'year_level', 'section_code')->get();
    expect($groups)->toHaveCount(52);
    expect($groups->every(fn (Student $group): bool => (int) $group->total === 40))->toBeTrue();
    expect(Subject::count())->toBe(69);
    expect(Grade::where('grade', '<', 75)->count())->toBeGreaterThan(0);
    expect(Grade::where('grade', '>=', 75)->count())->toBeGreaterThan(0);
    expect(DB::table('student_subject')->count())->toBeGreaterThan(Grade::count());
    expect($existing->fresh()->name)->toBe('Existing Student');
    expect($existingGrade->fresh()->grade)->toBe('82.50');
    $gradeCount = Grade::count();

    $this->seed(DemoAcademicSeeder::class);

    expect(Student::count())->toBe(2080);
    expect(Grade::count())->toBe($gradeCount);
});
