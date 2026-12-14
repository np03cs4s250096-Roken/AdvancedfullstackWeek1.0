<x-layouts.app title="Courses">
    <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Learning catalog</p>
            <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-gray-500">Explore the programs offered by the institute.</p>
        </div>
        @can('manage-records')
            <a href="{{ route('courses.create') }}"
               class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 md:w-auto">
                + Add course
            </a>
        @else
            <span class="inline-flex w-fit rounded-full border border-gray-300 px-3 py-1 text-xs font-medium text-gray-600">View only</span>
        @endcan
    </header>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Course catalog</h2>
                <p class="text-sm text-gray-500">All courses you are allowed to see.</p>
            </div>
            <span id="course-count" class="w-fit rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">{{ $courses->count() }} {{ Str::plural('course', $courses->count()) }}</span>
        </div>

        <div class="flex gap-2 p-4">
            <input type="search" id="course-search" placeholder="Search by course name..." aria-label="Search courses"
                   class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <button type="button" id="course-search-btn"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Search</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Course</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <span class="block font-medium text-gray-900">{{ $course->name }}</span>
                                @if($course->description)
                                    <span class="block text-gray-500">{{ Str::limit($course->description, 75) }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3"><span class="rounded bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">{{ $course->difficulty }}</span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <a class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('courses.show', $course) }}">View</a>
                                    @can('manage-records')
                                        <a class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('courses.edit', $course) }}">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                <strong class="block text-gray-900">No courses yet</strong>
                                <span>New courses will appear here.</span>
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

        const quietBtn = 'rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50';
        const dangerBtn = 'cursor-pointer rounded-md border border-red-200 bg-white px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50';

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function shorten(text, max) {
            return text.length > max ? text.slice(0, max - 3) + '...' : text;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const description = course.description
                ? `<span class="block text-gray-500">${escapeHtml(shorten(course.description, 75))}</span>` : '';
            const weeks = course.duration === 1 ? 'week' : 'weeks';
            const statusClass = course.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600';
            const statusText = course.is_active ? 'Active' : 'Inactive';
            const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const adminButtons = canManage ? `
                <a class="${quietBtn}" href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="${dangerBtn}">Delete</button>
                </form>` : '';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="block font-medium text-gray-900">${escapeHtml(course.name)}</span>
                        ${description}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration} ${weeks}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-gray-900">${fee}</td>
                    <td class="px-4 py-3"><span class="rounded bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">${escapeHtml(course.difficulty)}</span></td>
                    <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium ${statusClass}">${statusText}</span></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a class="${quietBtn}" href="/courses/${course.id}">View</a>
                            ${adminButtons}
                        </div>
                    </td>
                </tr>`;
        }

        async function searchCourses(search) {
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
                    courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-10 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }
                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-10 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Debounce: wait 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });

        document.querySelector('#course-search-btn').addEventListener('click', function () {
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
    </script>
</x-layouts.app>
