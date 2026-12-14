<x-layouts.app title="Students">
    <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">People directory</p>
            <h1 class="text-3xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-gray-500">Browse student records managed by the institute.</p>
        </div>
        @can('manage-records')
            <a href="{{ route('students.create') }}"
               class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 md:w-auto">
                + Add student
            </a>
        @else
            <span class="inline-flex w-fit rounded-full border border-gray-300 px-3 py-1 text-xs font-medium text-gray-600">View only</span>
        @endcan
    </header>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Student directory</h2>
                <p class="text-sm text-gray-500">Records created and maintained by the institute administrator.</p>
            </div>
            <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700" id="student-count"></span>
        </div>

        <div class="flex gap-2 p-4">
            <input type="search" id="student-search" placeholder="Search by name or email..." aria-label="Search students"
                   class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <button type="button" id="student-search-btn"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Search</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Student</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-2 border-t border-gray-200 p-4">
            <button type="button" id="student-previous"
                    class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next"
                    class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </section>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentTimeout;

    const studentBody = document.querySelector('#student-table-body');
    const canEdit = @json(auth()->user()->role === 'admin');

    const quietBtn = 'rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50';
    const dangerBtn = 'cursor-pointer rounded-md border border-red-200 bg-white px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50';

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="4" class="px-4 py-10 text-center text-gray-500">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

        let rows = '';
        data.students.forEach(student => {
            const editLink = canEdit
                ? `<a class="${quietBtn}" href="/students/${student.id}/edit">Edit</a>`
                : '';
            rows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a class="${quietBtn}" href="/students/${student.id}">View</a>
                            ${editLink}
                            <form action="/students/${student.id}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="${dangerBtn}">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });
        return rows;
    }

    function updateStudentPagination(current, last) {
        document.querySelector('#student-previous').disabled = current === 1;
        document.querySelector('#student-next').disabled = current >= last;
        document.querySelector('#student-page').textContent = `Page ${current}`;
    }

    async function loadStudents(page = 1) {
        const search = document.querySelector('#student-search').value.trim();

        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        const params = new URLSearchParams({ search: search, page: page });

        try {
            const response = await fetch(`/students/data?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const data = await response.json();

            studentBody.innerHTML = renderStudents(data);

            document.querySelector('#student-count').textContent = `${data.total} ${data.total === 1 ? 'student' : 'students'}`;
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            studentBody.innerHTML =
                '<tr><td colspan="4" class="px-4 py-10 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounce: search always starts from page 1
    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentTimeout);
        studentTimeout = setTimeout(() => loadStudents(1), 300);
    });

    document.querySelector('#student-search-btn').addEventListener('click', function () {
        clearTimeout(studentTimeout);
        loadStudents(1);
    });

    document.querySelector('#student-search').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(studentTimeout);
            loadStudents(1);
        }
    });
</script>
</x-layouts.app>
