@if (! $student)
    Select a student to see subjects available for grading.
@elseif ($editing)
    Edit the grade for the selected subject. Each student can have one grade per subject.
@else
    @if ($hasAvailableSubjects)
        Only enrolled subjects without a recorded grade are shown.
    @else
        There are no ungraded subjects for this student.
    @endif
    <a class="sgm-inline-link" href="{{ route('filament.admin.resources.grades.index', ['filters' => ['student' => ['value' => $student->id]]]) }}">View or edit existing grades</a>
    ·
    <a class="sgm-inline-link" href="{{ route('filament.admin.resources.students.edit', ['record' => $student->id]) }}">Manage enrolled subjects</a>
@endif
