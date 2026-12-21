<section class="sgm-welcome" aria-label="Academic dashboard">
    <div class="sgm-welcome-content">
        <h2>Welcome, {{ auth()->user()->name }}</h2>
        <p>Manage student information, subject enrollment, and academic grades.</p>
        <div class="sgm-quick-actions">
            <a class="sgm-action-primary" href="{{ route('filament.admin.resources.students.create') }}">Add student</a>
            <a class="sgm-action-secondary" href="{{ route('filament.admin.resources.grades.create') }}">Record grade</a>
        </div>
    </div>
    <div class="sgm-welcome-decoration" aria-hidden="true"></div>
</section>
