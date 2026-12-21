<?php

use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Filament\Resources\Grades\Pages\CreateGrade;
use App\Filament\Resources\Grades\Pages\EditGrade;
use App\Filament\Resources\Grades\Pages\ListGrades;
use App\Filament\Resources\Students\Pages\CreateStudent;
use App\Filament\Resources\Students\Pages\ListStudents;
use App\Filament\Resources\Subjects\Pages\ListSubjects;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Filament\Forms\Components\Select;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

test('guests must sign in to access the admin dashboard', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('the dashboard and all four resource pages render for a signed-in user', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/admin')->assertOk()->assertSee('Student Grade Management');

    foreach (['students', 'subjects', 'grades', 'users'] as $resource) {
        $this->get("/admin/{$resource}")->assertOk();
        $this->get("/admin/{$resource}/create")->assertOk();
    }
});

test('students can enroll in subjects shared by other students', function () {
    $this->actingAs(User::factory()->create());
    $subjects = Subject::factory()->count(2)->create();
    $otherStudent = Student::factory()->create();
    $otherStudent->subjects()->attach($subjects->first());

    Livewire::test(CreateStudent::class)
        ->fillForm([
            'id_number' => '12345',
            'name' => 'Demo Student',
            'gender' => 'Other',
            'year_level' => '1st Year',
            'course' => 'BS Information Technology',
            'section_code' => '101',
            'subjects' => $subjects->modelKeys(),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $student = Student::where('id_number', '12345')->firstOrFail();
    expect($student->subjects()->count())->toBe(2);
    expect($subjects->first()->students()->count())->toBe(2);
});

test('course cards show all offered courses and the student table narrows by course', function () {
    $this->actingAs(User::factory()->create());
    $technologyStudent = Student::factory()->create(['course' => 'BS Information Technology']);
    $scienceStudent = Student::factory()->create(['course' => 'BS Computer Science']);

    Livewire::test(ListStudents::class)
        ->assertSee('Select a course')
        ->assertSee('BS Software Engineering')
        ->assertCanSeeTableRecords([$technologyStudent, $scienceStudent]);

    Livewire::withQueryParams(['course' => 'BS Information Technology'])->test(ListStudents::class)
        ->assertSee('Select a year level')
        ->assertSee('4th Year')
        ->assertCanSeeTableRecords([$technologyStudent])
        ->assertCanNotSeeTableRecords([$scienceStudent]);
});

test('the student table narrows to a year level and section code within the selected course', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '101']);
    $otherSection = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '102']);
    $otherYear = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '2nd Year', 'section_code' => '101']);
    $otherCourse = Student::factory()->create(['course' => 'BS Computer Science', 'year_level' => '1st Year', 'section_code' => '101']);

    Livewire::withQueryParams(['course' => 'BS Information Technology', 'year' => '1st Year'])->test(ListStudents::class)
        ->assertSee('Select a section')
        ->assertSee('Section 101')
        ->assertSee('Section 102')
        ->assertCanSeeTableRecords([$student, $otherSection])
        ->assertCanNotSeeTableRecords([$otherYear, $otherCourse]);

    Livewire::withQueryParams(['course' => 'BS Information Technology', 'year' => '1st Year', 'section' => '101'])->test(ListStudents::class)
        ->assertCanSeeTableRecords([$student])
        ->assertCanNotSeeTableRecords([$otherSection, $otherYear, $otherCourse]);
});

test('subject cards and records follow the selected academic group without duplicating shared subjects', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '101']);
    $classmate = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '101']);
    $otherStudent = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '102']);
    $shared = Subject::factory()->create();
    $other = Subject::factory()->create();
    $unassigned = Subject::factory()->create();
    $student->subjects()->attach($shared);
    $classmate->subjects()->attach($shared);
    $otherStudent->subjects()->attach([$shared->id, $other->id]);

    Livewire::withQueryParams([])->test(ListSubjects::class)
        ->assertSee('Select a course')
        ->assertCanSeeTableRecords([$shared, $other, $unassigned]);

    Livewire::withQueryParams(['course' => 'BS Information Technology', 'year' => '1st Year', 'section' => '101'])->test(ListSubjects::class)
        ->assertSee('Section 101')
        ->assertCanSeeTableRecords([$shared])
        ->assertCanNotSeeTableRecords([$other, $unassigned])
        ->assertCountTableRecords(1);
});

test('grade cards and grade creation respect the selected academic group', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '101']);
    $otherStudent = Student::factory()->create(['course' => 'BS Information Technology', 'year_level' => '1st Year', 'section_code' => '102']);
    $otherCourse = Student::factory()->create(['course' => 'BS Computer Science', 'year_level' => '1st Year', 'section_code' => '101']);
    $grade = Grade::factory()->for($student)->create();
    $otherGrade = Grade::factory()->for($otherStudent)->create();
    $otherCourseGrade = Grade::factory()->for($otherCourse)->create();
    $parameters = ['course' => 'BS Information Technology', 'year' => '1st Year', 'section' => '101'];

    Livewire::withQueryParams($parameters)->test(ListGrades::class)
        ->assertSee('Select a section')
        ->assertCanSeeTableRecords([$grade])
        ->assertCanNotSeeTableRecords([$otherGrade, $otherCourseGrade]);

    Livewire::withQueryParams($parameters)->test(CreateGrade::class)
        ->assertFormFieldExists('student_id', fn (Select $field): bool => $field->getOptions() === [
            $student->id => $student->name,
        ]);
});

test('a grade can be recorded for an enrolled subject', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create();
    $subject = Subject::factory()->create();
    $student->subjects()->attach($subject);

    Livewire::test(CreateGrade::class)
        ->fillForm([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'grade' => 91.5,
            'graded_on' => '2026-12-01',
            'remarks' => 'Passed',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('grades', [
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'grade' => 91.5,
    ]);
});

test('the same student cannot receive a second grade for the same subject', function () {
    $this->actingAs(User::factory()->create());
    $grade = Grade::factory()->create();

    Livewire::test(CreateGrade::class)
        ->fillForm([
            'student_id' => $grade->student_id,
            'subject_id' => $grade->subject_id,
            'grade' => 90,
            'graded_on' => '2026-12-01',
        ])
        ->call('create')
        ->assertHasFormErrors(['subject_id']);

    expect(Grade::count())->toBe(1);
});

test('the grade form offers only enrolled subjects without existing grades', function () {
    $this->actingAs(User::factory()->create());
    $grade = Grade::factory()->create();
    $availableSubject = Subject::factory()->create();
    $grade->student->subjects()->attach($availableSubject);

    Livewire::test(CreateGrade::class)
        ->fillForm(['student_id' => $grade->student_id])
        ->assertFormFieldExists('subject_id', fn (Select $field): bool => $field->getOptions() === [
            $availableSubject->id => $availableSubject->name,
        ])
        ->assertSee('View or edit existing grades');
});

test('an existing grade can be edited without triggering duplicate validation', function () {
    $this->actingAs(User::factory()->create());
    $grade = Grade::factory()->create();

    Livewire::test(EditGrade::class, ['record' => $grade->id])
        ->fillForm(['grade' => 99.79])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($grade->fresh()->grade)->toBe('99.79');
});

test('editing user details with a blank password preserves the existing password', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $password = $user->password;

    Livewire::test(EditUser::class, ['record' => $user->id])
        ->fillForm(['name' => 'Updated Name', 'password' => null])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($user->fresh()->password)->toBe($password);
    expect($user->fresh()->name)->toBe('Updated Name');
});

test('accounts created by an administrator can sign in regardless of email capitalization', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'New Administrator',
            'email' => 'New.Admin@example.test',
            'password' => 'DemoPassword923!',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::where('email', 'new.admin@example.test')->firstOrFail();
    expect(Hash::check('DemoPassword923!', $user->password))->toBeTrue();
    auth()->logout();

    Livewire::test(Login::class)
        ->fillForm(['email' => 'NEW.ADMIN@example.test', 'password' => 'DemoPassword923!'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($user);
});

test('a guest can create an account from the registration page and enter the admin panel', function () {
    $this->get('/admin/login')->assertOk()->assertSee('/admin/register');
    $this->get('/admin/register')->assertOk();

    Livewire::test(Register::class)
        ->fillForm([
            'name' => 'Registered User',
            'email' => 'New.Signup@example.test',
            'password' => 'SignupPassword923!',
            'passwordConfirmation' => 'SignupPassword923!',
        ])
        ->call('register')
        ->assertHasNoFormErrors();

    $user = User::where('email', 'new.signup@example.test')->firstOrFail();
    expect(Hash::check('SignupPassword923!', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
    $this->get('/admin')->assertOk();
});

test('registration rejects an existing email address even when its capitalization differs', function () {
    User::factory()->create(['email' => 'duplicate@example.test']);

    Livewire::test(Register::class)
        ->fillForm([
            'name' => 'Duplicate User',
            'email' => 'DUPLICATE@example.test',
            'password' => 'SignupPassword923!',
            'passwordConfirmation' => 'SignupPassword923!',
        ])
        ->call('register')
        ->assertHasFormErrors(['email']);

    expect(User::count())->toBe(1);
});

test('a student grade summary displays recorded and ungraded subjects with an unweighted average', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create(['name' => 'Summary Student']);
    $first = Subject::factory()->create(['name' => 'First Subject', 'units' => 3]);
    $second = Subject::factory()->create(['name' => 'Second Subject', 'units' => 1]);
    $ungraded = Subject::factory()->create(['name' => 'Pending Subject']);
    Grade::factory()->for($student)->for($first)->create(['grade' => 90]);
    Grade::factory()->for($student)->for($second)->create(['grade' => 60]);
    $student->subjects()->attach($ungraded);
    $otherGrade = Grade::factory()->create(['grade' => 100]);

    $this->get("/admin/students/{$student->id}")
        ->assertOk()
        ->assertSee('Summary Student')
        ->assertSee('First Subject')
        ->assertSee('Second Subject')
        ->assertSee('Pending Subject')
        ->assertSee('75.00')
        ->assertSee('Not graded')
        ->assertSee('Passed')
        ->assertSee('Failed')
        ->assertDontSee($otherGrade->subject->name);

    Livewire::test(ListStudents::class)
        ->assertTableColumnFormattedStateSet('grades_avg_grade', '75.00', $student);
});

test('a student without recorded grades has no general average', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create();

    $this->get("/admin/students/{$student->id}")
        ->assertOk()
        ->assertSee('No enrolled subjects yet.')
        ->assertSee('<strong>—</strong>', false)
        ->assertDontSee('<strong>0.00</strong>', false);
});

test('grade results use the passing threshold and recalculate the summary after a grade changes', function () {
    $this->actingAs(User::factory()->create());
    $student = Student::factory()->create();
    $passing = Grade::factory()->for($student)->create(['grade' => 75]);
    $failing = Grade::factory()->for($student)->create(['grade' => 74.99]);
    $zero = Grade::factory()->for($student)->create(['grade' => 0]);

    Livewire::test(ListGrades::class)
        ->assertTableColumnStateSet('result', 'Passed', $passing)
        ->assertTableColumnStateSet('result', 'Failed', $failing)
        ->assertTableColumnStateSet('result', 'Failed', $zero);

    $failing->update(['grade' => 90]);

    $this->get("/admin/students/{$student->id}")
        ->assertOk()
        ->assertSee('55.00');
});

test('guests cannot access a student grade summary', function () {
    $student = Student::factory()->create();

    $this->get("/admin/students/{$student->id}")->assertRedirect('/admin/login');
});
