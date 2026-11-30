<x-layouts.app title="Students">
    <header class="page-header">
        <div>
            <p class="eyebrow">People directory</p>
            <h1>Students</h1>
            <p class="page-description">Browse student records managed by the institute.</p>
        </div>
        @can('manage-records')
            <a href="{{ route('students.create') }}" class="btn">＋ Add student</a>
        @else
            <span class="access-badge">View only</span>
        @endcan
    </header>

    <section class="table-card">
        <div class="table-heading">
            <div>
                <h2>Student directory</h2>
                <p>Records created and maintained by the institute administrator.</p>
            </div>
            <span class="record-count">{{ $students->count() }} {{ Str::plural('student', $students->count()) }}</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td><span class="primary-cell">{{ $student->name }}</span></td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-quiet" href="{{ route('students.show', $student) }}">View</a>
                                    @can('manage-records')
                                        <x-delete-form :action="route('students.destroy', $student)" />
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>No students yet</strong>
                                    <span>Student records added by the administrator will appear here.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>