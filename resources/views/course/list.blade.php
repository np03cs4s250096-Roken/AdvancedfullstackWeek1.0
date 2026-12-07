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
            <span class="record-count" id="course-count">{{ $courses->count() }} {{ Str::plural('course', $courses->count()) }}</span>
        </div>
        <div class="search-bar" style="padding: 0 1.5rem 1rem;">
            <input type="search" id="course-search" placeholder="Search by course name..." aria-label="Search courses">
            <button type="button" id="course-search-btn" class="btn">Search</button>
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
                <tbody id="course-results">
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
                                        <a class="btn btn-quiet" href="{{ route('courses.edit', $course) }}">Edit</a>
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

    <script>
        const canManage = @json(auth()->user()->can('manage-records'));
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseCount = document.querySelector('#course-count');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function shorten(text, max) {
            return text.length > max ? text.slice(0, max - 3) + '...' : text;
        }

        function buildTableRow(course) {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') ?? '';

            const description = course.description
                ? `<span class="secondary-cell">${escapeHtml(shorten(course.description, 75))}</span>`
                : '';
            const weeks = course.duration === 1 ? 'week' : 'weeks';
            const statusClass = course.is_active ? 'status-active' : 'status-inactive';
            const statusText = course.is_active ? 'Active' : 'Inactive';
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2, maximumFractionDigits: 2
            });

            const editLink = canManage
                ? `<a class="btn btn-quiet" href="/courses/${course.id}/edit">Edit</a>`
                : '';

            const deleteForm = canManage ? `
                <form action="/courses/${course.id}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>` : '';

            return `
                <tr>
                    <td>
                        <span class="primary-cell">${escapeHtml(course.name)}</span>
                        ${description}
                    </td>
                    <td>${course.duration} ${weeks}</td>
                    <td class="fee-cell">${fee}</td>
                    <td><span class="tag">${escapeHtml(course.difficulty)}</span></td>
                    <td><span class="status ${statusClass}">${statusText}</span></td>
                    <td>
                        <div class="table-actions">
                            <a class="btn btn-quiet" href="/courses/${course.id}">View</a>
                            ${editLink}
                            ${deleteForm}
                        </div>
                    </td>
                </tr>`;
        }

        async function searchCourses(search) {
            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();
                courseCount.textContent = `${courses.length} ${courses.length === 1 ? 'course' : 'courses'}`;

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="6"><div class="empty-state"><strong>No courses found.</strong></div></td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose
                }
                courseResults.innerHTML =
                    '<tr><td colspan="6"><div class="empty-state"><strong>Something went wrong. Please try again.</strong></div></td></tr>';
            }
        }

        // Debounce: wait 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });
    
        // Search button and Enter key search straight away (no waiting)
        const courseSearchBtn = document.querySelector('#course-search-btn');
        courseSearchBtn.addEventListener('click', function () {
            clearTimeout(searchTimeout);
            searchCourses(searchInput.value.trim());
        });
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimeout);
                searchCourses(this.value.trim());
            }
        });
    
        /* search-click-fix */
        document.addEventListener('click', function (e) {
            if (e.target.closest('#course-search-btn')) {
                clearTimeout(searchTimeout);
                searchCourses(document.querySelector('#course-search').value.trim());
            }
        });
    </script>
</x-layouts.app>