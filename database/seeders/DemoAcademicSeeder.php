<?php

namespace Database\Seeders;

use App\Enums\StudentEnums;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Random\Engine\Mt19937;
use Random\Randomizer;

class DemoAcademicSeeder extends Seeder
{
    private const SECTION_SIZE = 40;

    private const SUBJECTS = [
        'BS Computer Science' => ['CS', [
            ['Computing Fundamentals', 'Programming Fundamentals', 'Discrete Mathematics', 'Digital Logic'],
            ['Data Structures', 'Object-Oriented Programming', 'Computer Organization', 'Algorithms'],
            ['Operating Systems', 'Artificial Intelligence', 'Theory of Computation', 'Computer Networks'],
            ['Machine Learning', 'Computer Graphics', 'Parallel Computing', 'Computing Research'],
        ]],
        'BS Information Technology' => ['IT', [
            ['Introduction to Computing', 'Computer Programming', 'Database Management', 'Computer Systems'],
            ['Object-Oriented Programming', 'Web Development', 'Information Management', 'Networking'],
            ['Application Development', 'Systems Integration', 'Information Assurance', 'Mobile Development'],
            ['Cloud Computing', 'IT Project Management', 'Systems Administration', 'IT Capstone'],
        ]],
        'BS Information Systems' => ['IS', [
            ['Information Systems Fundamentals', 'Business Computing', 'Programming Essentials', 'Business Processes'],
            ['Systems Analysis', 'Business Data Management', 'Enterprise Applications', 'Accounting Systems'],
            ['Business Analytics', 'Enterprise Architecture', 'IT Governance', 'Process Modeling'],
            ['Business Intelligence', 'Information Systems Strategy', 'IT Service Management', 'IS Capstone'],
        ]],
        'BS Software Engineering' => ['SE', [
            ['Software Engineering Fundamentals', 'Programming Principles', 'Logic and Design', 'Computer Architecture'],
            ['Software Requirements', 'Software Design', 'Data Structures', 'Software Testing'],
            ['Software Architecture', 'Agile Development', 'Secure Software', 'DevOps Fundamentals'],
            ['Software Quality Assurance', 'Software Project Management', 'Distributed Systems', 'SE Capstone'],
        ]],
    ];

    private const GENERAL_SUBJECTS = ['Mathematics', 'Technical Communication', 'Ethics in Computing', 'Professional Development'];

    private const FIRST_NAMES = [
        'Male' => ['Adrian', 'Angelo', 'Anton', 'Bryan', 'Carlos', 'Christian', 'Daniel', 'David', 'Elijah', 'Emmanuel', 'Gabriel', 'Ian', 'Isaac', 'Jacob', 'Jared', 'Jericho', 'John', 'Joshua', 'Julian', 'Kyle', 'Lance', 'Leon', 'Luis', 'Marco', 'Miguel', 'Nathan', 'Noah', 'Paolo', 'Patrick', 'Rafael', 'Ramon', 'Renz', 'Samuel', 'Sebastian', 'Vincent', 'Zachary'],
        'Female' => ['Abigail', 'Alexa', 'Alyssa', 'Andrea', 'Angela', 'Beatrice', 'Bianca', 'Camille', 'Carla', 'Celine', 'Chloe', 'Clarisse', 'Danica', 'Diana', 'Elaine', 'Ella', 'Erika', 'Faith', 'Gabrielle', 'Hannah', 'Isabel', 'Jasmine', 'Jenna', 'Julia', 'Katrina', 'Kristine', 'Lea', 'Lianne', 'Mara', 'Maria', 'Nicole', 'Patricia', 'Rhea', 'Sofia', 'Trisha', 'Zoe'],
        'Other' => ['Alex', 'Avery', 'Casey', 'Charlie', 'Drew', 'Jamie', 'Jordan', 'Kai', 'Morgan', 'Reese', 'Riley', 'Sam', 'Taylor'],
    ];

    private const SURNAMES = ['Abad', 'Aguilar', 'Alcantara', 'Alonzo', 'Aquino', 'Bautista', 'Bernardo', 'Caballero', 'Cabrera', 'Cabrido', 'Castillo', 'Castro', 'Cruz', 'David', 'De Guzman', 'De Leon', 'De Vera', 'Del Rosario', 'Dela Cruz', 'Diaz', 'Domingo', 'Enriquez', 'Escobar', 'Flores', 'Garcia', 'Gonzales', 'Gutierrez', 'Hernandez', 'Jimenez', 'Lacson', 'Lim', 'Lopez', 'Manalo', 'Marquez', 'Mendoza', 'Morales', 'Navarro', 'Ocampo', 'Padilla', 'Pascual', 'Perez', 'Ramos', 'Reyes', 'Rivera', 'Rodriguez', 'Romero', 'Salazar', 'Santos', 'Soriano', 'Torres', 'Valdez', 'Velasco', 'Villanueva', 'Yap'];

    /**
     * Fill demo sections without changing existing student records.
     */
    public function run(): void
    {
        $randomizer = new Randomizer(new Mt19937(20261222));

        DB::transaction(function () use ($randomizer): void {
            $usedIds = Student::pluck('id_number')->flip()->all();
            $nextId = 20000;

            foreach (self::SUBJECTS as $course => [$prefix, $subjectNames]) {
                $sectionCount = $prefix === 'IT' ? 4 : 3;

                foreach (array_values(StudentEnums::getYearLevelOptions()) as $index => $yearLevel) {
                    $year = $index + 1;
                    $subjectIds = $this->subjectIds($prefix, $year, $subjectNames[$index]);

                    for ($section = 1; $section <= $sectionCount; $section++) {
                        $sectionCode = (string) ($year * 100 + $section);
                        $existing = Student::query()->inAcademicGroup($course, $yearLevel, $sectionCode)->count();

                        for ($position = $existing; $position < self::SECTION_SIZE; $position++) {
                            while (isset($usedIds[(string) $nextId])) {
                                $nextId++;
                            }

                            $idNumber = (string) $nextId++;
                            $usedIds[$idNumber] = true;
                            $genderRoll = $randomizer->getInt(1, 100);
                            $gender = $genderRoll <= 47 ? 'Male' : ($genderRoll <= 94 ? 'Female' : 'Other');
                            $firstNames = self::FIRST_NAMES[$gender];
                            $firstName = $firstNames[$randomizer->getInt(0, count($firstNames) - 1)];
                            $surname = self::SURNAMES[$randomizer->getInt(0, count(self::SURNAMES) - 1)];

                            $student = Student::create([
                                'id_number' => $idNumber,
                                'name' => $firstName.' '.chr($randomizer->getInt(65, 90)).'. '.$surname,
                                'gender' => $gender,
                                'year_level' => $yearLevel,
                                'course' => $course,
                                'section_code' => $sectionCode,
                            ]);

                            $student->subjects()->attach($subjectIds);
                            $this->recordGrades($student, $subjectIds, $randomizer);
                        }
                    }
                }
            }
        });
    }

    /**
     * @param  array<int, string>  $subjectNames
     * @return array<int, int>
     */
    private function subjectIds(string $prefix, int $year, array $subjectNames): array
    {
        $codes = [];

        foreach ($subjectNames as $index => $name) {
            $codes[] = Subject::firstOrCreate(
                ['code' => $prefix.($year * 100 + $index + 1)],
                ['name' => $name, 'units' => 3, 'semester' => 'First Semester', 'description' => 'Fictional demonstration curriculum.'],
            )->id;
        }

        $codes[] = Subject::firstOrCreate(
            ['code' => 'GE'.($year * 100 + 1)],
            ['name' => self::GENERAL_SUBJECTS[$year - 1], 'units' => 3, 'semester' => 'First Semester', 'description' => 'Fictional demonstration curriculum.'],
        )->id;

        return $codes;
    }

    /**
     * @param  array<int, int>  $subjectIds
     */
    private function recordGrades(Student $student, array $subjectIds, Randomizer $randomizer): void
    {
        $grades = [];
        $academicLevel = $randomizer->getInt(7000, 9800);
        $timestamp = now();

        foreach ($subjectIds as $subjectId) {
            if ($randomizer->getInt(1, 100) <= 10) {
                continue;
            }

            $score = max(60, min(100, ($academicLevel + $randomizer->getInt(-700, 700)) / 100));

            $grades[] = [
                'student_id' => $student->id,
                'subject_id' => $subjectId,
                'grade' => $score,
                'graded_on' => today()->subDays($randomizer->getInt(0, 21))->toDateString(),
                'remarks' => $score >= Grade::PASSING_GRADE ? 'Passed' : 'Needs improvement',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        if ($grades !== []) {
            Grade::insert($grades);
        }
    }
}
