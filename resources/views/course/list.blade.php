<x-layouts.app title="Courses">
    <header class="page-header">
        <div>
            <p class="eyebrow">Learning catalog</p>
            <h1>Courses</h1>
            <p class="page-description">Explore the programs offered by the institute.</p>
        </div>
        @can('manage-records')
            <a href="{{ route('courses.create') }}" class="btn">＋ Add course</a>
        @else
            <span class="access-badge">View only</span>
        @endcan
    </header>

    <section class="table-card">
        <div class="table-heading">
            <div>
                <h2>Course catalog</h2>
                <p>All courses created by the institute administrator.</p>
            </div>
            <span class="record-count">{{ $courses->count() }} {{ Str::plural('course', $courses->count()) }}</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>
                                <span class="primary-cell">{{ $course->name }}</span>
                                @if($course->description)
                                    <span class="secondary-cell">{{ Str::limit($course->description, 75) }}</span>
                                @endif
                            </td>
                            <td>{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                            <td class="fee-cell">{{ number_format($course->fee, 2) }}</td>
                            <td><span class="tag">{{ $course->difficulty }}</span></td>
                            <td><span class="status {{ $course->is_active ? 'status-active' : 'status-inactive' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-quiet" href="{{ route('courses.show', $course) }}">View</a>
                                    @can('manage-records')
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <strong>No courses yet</strong>
                                    <span>New courses added by the administrator will appear here.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>