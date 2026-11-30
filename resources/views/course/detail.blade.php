<x-layouts.app title="Course Details">
    <header class="page-header">
        <div>
            <p class="eyebrow">Course details</p>
            <h1>{{ $course->name }}</h1>
            <p class="page-description">{{ $course->description ?: 'Program information and enrollment details.' }}</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-quiet">← All courses</a>
    </header>

    <section class="detail-card">
        <div class="detail-grid">
            <div class="detail-item"><span>Duration</span><strong>{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</strong></div>
            <div class="detail-item"><span>Course fee</span><strong>{{ number_format($course->fee, 2) }}</strong></div>
            <div class="detail-item"><span>Difficulty</span><strong>{{ $course->difficulty }}</strong></div>
            <div class="detail-item"><span>Status</span><strong>{{ $course->is_active ? 'Active' : 'Inactive' }}</strong></div>
        </div>
        @can('manage-records')
            <div class="detail-actions">
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        @endcan
    </section>
</x-layouts.app>