<section class="sgm-academic-navigation" aria-label="Student grade summary">
    <div class="sgm-welcome">
        <div class="sgm-welcome-content">
            <h2>{{ $student->name }}</h2>
            <p>ID {{ $student->id_number }} · {{ $student->course }}</p>
            <p>{{ $student->year_level }} · Section {{ $student->section_code ?? 'Unassigned' }}</p>
        </div>
        <div class="sgm-welcome-decoration" aria-hidden="true"></div>
    </div>

    <div class="sgm-academic-grid">
        <div class="sgm-academic-card sgm-summary-stat">
            <span class="sgm-academic-card-label">General average</span>
            <strong>{{ $generalAverage === null ? '—' : number_format($generalAverage, 2) }}</strong>
            <span class="sgm-academic-card-description">Average of recorded grades</span>
        </div>
        <div class="sgm-academic-card sgm-summary-stat">
            <span class="sgm-academic-card-label">Subjects graded</span>
            <strong>{{ $gradesBySubject->count() }} / {{ $subjects->count() }}</strong>
            <span class="sgm-academic-card-description">{{ $ungraded }} awaiting grades</span>
        </div>
        <div class="sgm-academic-card sgm-summary-stat">
            <span class="sgm-academic-card-label">Passed</span>
            <strong>{{ $passed }}</strong>
            <span><x-filament::badge color="success">{{ $passingGrade }} and above</x-filament::badge></span>
        </div>
        <div class="sgm-academic-card sgm-summary-stat">
            <span class="sgm-academic-card-label">Failed</span>
            <strong>{{ $failed }}</strong>
            <span><x-filament::badge color="danger">Below {{ $passingGrade }}</x-filament::badge></span>
        </div>
    </div>

    <x-filament::section heading="Subject grades">
        <x-slot name="description">All enrolled subjects. Ungraded subjects are not included in the general average; each recorded subject has equal weight.</x-slot>
        <div class="sgm-summary-table-scroll">
            <table class="sgm-summary-table">
                <thead>
                    <tr>
                        <th scope="col">Subject code</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Grade</th>
                        <th scope="col">Result</th>
                        <th scope="col">Date recorded</th>
                        <th scope="col">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        @php($grade = $gradesBySubject->get($subject->id))
                        <tr>
                            <td>{{ $subject->code }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>{{ $grade ? number_format((float) $grade->grade, 2) : '—' }}</td>
                            <td>
                                @if ($grade)
                                    <x-filament::badge :color="$grade->isPassing() ? 'success' : 'danger'">{{ $grade->isPassing() ? 'Passed' : 'Failed' }}</x-filament::badge>
                                @else
                                    <x-filament::badge color="gray">Not graded</x-filament::badge>
                                @endif
                            </td>
                            <td>{{ $grade?->graded_on?->format('M d, Y') ?? '—' }}</td>
                            <td>{{ $grade?->remarks ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No enrolled subjects yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</section>
