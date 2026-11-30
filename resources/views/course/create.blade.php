<x-layouts.app title="Create Course">
    <header class="page-header">
        <div>
            <p class="eyebrow">Course catalog</p>
            <h1>Add a course</h1>
            <p class="page-description">Enter the details for a new institute program.</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-quiet">← All courses</a>
    </header>

    <form action="{{ route('courses.store') }}" method="POST" class="form-card">
        @csrf
        <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />

        <div class="form-actions">
            <button type="submit" class="btn">Save course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-quiet">Cancel</a>
        </div>
    </form>
</x-layouts.app>