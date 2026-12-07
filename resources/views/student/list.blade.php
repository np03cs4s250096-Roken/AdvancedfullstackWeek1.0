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
            <span class="record-count" id="student-count"></span>
        </div>
        <div class="table-scroll">
            <div class="search-bar" style="padding: 1rem 1.5rem;">
            <input type="search" id="student-search" placeholder="Search by name or email..." aria-label="Search students">
            <button type="button" id="student-search-btn" class="btn">Search</button>
        </div>

    <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
        </tbody>
            </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
    </div>
        </div>
    </section>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentTimeout;

    const studentBody = document.querySelector('#student-table-body');
    const canEdit = @json(auth()->user()->role === 'admin');

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="4">No students found.</td></tr>';
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        let rows = '';
        
        data.students.forEach(student => {
            const editLink = canEdit
                ? `<a class="btn btn-quiet" href="/students/${student.id}/edit">Edit</a>`
                : '';
            rows += `
                <tr>
                    <td><span class="primary-cell">${escapeHtml(student.name)}</span></td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <div class="table-actions">
                            <a class="btn btn-quiet" href="/students/${student.id}">View</a>
                            ${editLink}
                            <form action="/students/${student.id}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Delete</button>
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
                '<tr><td colspan="4">Something went wrong. Please try again.</td></tr>';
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

    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentTimeout);
        studentTimeout = setTimeout(() => {
            loadStudents(1); // search always starts from page 1
        }, 300);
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
    
        /* search-click-fix */
        document.addEventListener('click', function (e) {
            if (e.target.closest('#student-search-btn')) {
                clearTimeout(studentTimeout);
                loadStudents(1);
            }
        });
    </script>
</x-layouts.app>