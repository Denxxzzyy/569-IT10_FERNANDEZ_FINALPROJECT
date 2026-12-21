<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class StudentGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = collect([
            ['IT101', 'Introduction to Computing', 3],
            ['IT102', 'Computer Programming', 3],
            ['IT103', 'Database Management', 3],
            ['GE101', 'Mathematics', 3],
        ])->map(fn (array $subject) => Subject::firstOrCreate(
            ['code' => $subject[0]],
            ['name' => $subject[1], 'units' => $subject[2], 'semester' => 'First Semester', 'description' => 'Sample subject for demonstration.'],
        ));

        $students = [
            ['10001', 'Alex Reyes', 'Male', '1st Year', 'BS Information Technology', '101'],
            ['10002', 'Jamie Santos', 'Female', '2nd Year', 'BS Information Technology', '201'],
            ['10003', 'Sam Cruz', 'Other', '1st Year', 'BS Computer Science', '101'],
            ['10004', 'Taylor Garcia', 'Female', '2nd Year', 'BS Information Systems', '201'],
        ];

        foreach ($students as $index => $details) {
            $student = Student::firstOrCreate(
                ['id_number' => $details[0]],
                ['name' => $details[1], 'gender' => $details[2], 'year_level' => $details[3], 'course' => $details[4], 'section_code' => $details[5]],
            );
            $enrolledSubjects = [$subjects[$index], $subjects[($index + 1) % 4]];
            $student->subjects()->syncWithoutDetaching(collect($enrolledSubjects)->pluck('id'));

            foreach ($enrolledSubjects as $subjectIndex => $subject) {
                Grade::firstOrCreate(
                    ['student_id' => $student->id, 'subject_id' => $subject->id],
                    ['grade' => 85 + $index * 2 + $subjectIndex, 'graded_on' => today(), 'remarks' => 'Passed'],
                );
            }
        }
    }
}
