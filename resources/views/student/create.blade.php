<x-layouts.app title="Create Student">
    <header class="page-header">
        <div>
            <p class="eyebrow">Student directory</p>
            <h1>Add a student</h1>
            <p class="page-description">Add a student record to the institute directory.</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-quiet">← All students</a>
    </header>

    <form action="{{ route('students.store') }}" method="POST" class="form-card">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />

        <div class="form-actions">
            <button type="submit" class="btn">Save student</button>
            <a href="{{ route('students.index') }}" class="btn btn-quiet">Cancel</a>
        </div>
    </form>
</x-layouts.app>