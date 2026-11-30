<x-layouts.app title="Student Details">
    <header class="page-header">
        <div>
            <p class="eyebrow">Student profile</p>
            <h1>{{ $student->name }}</h1>
            <p class="page-description">Student information managed by the institute.</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-quiet">← All students</a>
    </header>

    <section class="detail-card">
        <div class="detail-grid">
            <div class="detail-item"><span>Email</span><strong>{{ $student->email }}</strong></div>
            <div class="detail-item"><span>Phone</span><strong>{{ $student->phone }}</strong></div>
            <div class="detail-item"><span>Date of birth</span><strong>{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</strong></div>
            <div class="detail-item"><span>Age</span><strong>{{ $student->age ?? 'Not available' }}</strong></div>
            <div class="detail-item detail-item-wide"><span>Address</span><strong>{{ $student->address ?: 'Not provided' }}</strong></div>
        </div>
        @can('manage-records')
            <div class="detail-actions">
                <x-delete-form :action="route('students.destroy', $student)" />
            </div>
        @endcan
    </section>
</x-layouts.app>