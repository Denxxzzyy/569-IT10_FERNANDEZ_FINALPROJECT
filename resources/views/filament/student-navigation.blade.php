<section class="sgm-academic-navigation" aria-label="Browse {{ strtolower($pluralLabel) }} by course, year and section">
    <nav class="sgm-course-breadcrumb" aria-label="Academic selection">
        <a href="{{ $resource::getUrl('index') }}" @if (!$course) aria-current="page" @endif>All courses</a>
        @if ($course)
            <span aria-hidden="true">/</span>
            <a href="{{ $resource::getUrl('index', ['course' => $course]) }}" @if (!$year) aria-current="page" @endif>{{ $course }}</a>
        @endif
        @if ($year)
            <span aria-hidden="true">/</span>
            <a href="{{ $resource::getUrl('index', ['course' => $course, 'year' => $year]) }}" @if (blank($section)) aria-current="page" @endif>{{ $year }}</a>
        @endif
        @if (filled($section))
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $section === 'unassigned' ? 'Unassigned' : 'Section '.$section }}</span>
        @endif
    </nav>

    <h2 class="sgm-academic-heading">{{ !$course ? 'Select a course' : (!$year ? 'Select a year level' : 'Select a section') }}</h2>

    @if ($cards)
        <div class="sgm-academic-grid">
            @foreach ($cards as $card)
                <a
                    href="{{ $resource::getUrl('index', $card['parameters']) }}"
                    class="sgm-academic-card"
                    @if (filled($section) && ($card['parameters']['section'] ?? null) === $section) aria-current="page" @endif
                >
                    <span class="sgm-academic-card-label">{{ $card['label'] }}</span>
                    <strong>{{ $card['count'] }}</strong>
                    <span class="sgm-academic-card-description">{{ (int) $card['count'] === 1 ? $singularLabel : $pluralLabel }}</span>
                </a>
            @endforeach
        </div>
    @else
        <p class="sgm-academic-empty">There are no sections yet for this year level. Add a student with a section code to create one.</p>
    @endif

    <h2 class="sgm-academic-heading">{{ $singularLabel }} records
        @if (filled($section))
            <span class="sgm-academic-context">{{ $section === 'unassigned' ? 'Unassigned' : 'Section '.$section }}</span>
        @elseif ($year)
            <span class="sgm-academic-context">{{ $year }} · All sections</span>
        @elseif ($course)
            <span class="sgm-academic-context">All year levels</span>
        @endif
    </h2>
    @if ($description)
        <p class="sgm-academic-context">{{ $description }}</p>
    @endif
</section>
