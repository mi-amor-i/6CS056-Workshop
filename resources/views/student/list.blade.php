<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">+ Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
        // ---------- State ----------
        let currentStudentPage = 1;
        let lastStudentPage    = 1;
        let studentController  = null;   // AbortController for in-flight requests
        let studentSearchTimeout;        // Debounce timer

        // ---------- DOM refs ----------
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch    = document.querySelector('#student-search');

        // ---------- Row builder ----------
        function buildStudentRows(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5">No students found.</td></tr>`;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            return data.students.map(student => `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>
                        <a href="/students/${student.id}" class="btn">View</a>
                        <a href="/students/${student.id}/edit" class="btn">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline-form"
                              onSubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        // ---------- Pagination controls ----------
        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled     = currentPage === lastPage;
            document.querySelector('#student-page').textContent  = `Page ${currentPage}`;
        }

        // ---------- Load students (fetch) ----------
        async function loadStudents(page = 1) {
            // Abort any previous request
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const search = studentSearch.value.trim();
            const params = new URLSearchParams({ page });
            if (search) params.set('search', search);

            const url = `/students/data?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                // Update table
                studentTableBody.innerHTML = buildStudentRows(data);

                // Update pagination state + controls
                currentStudentPage = data.current_page;
                lastStudentPage    = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Load failed:', error);
                studentTableBody.innerHTML =
                    `<tr><td colspan="5">Failed to load students. Please try again.</td></tr>`;
            }
        }

        // ---------- Initial load ----------
        document.addEventListener('DOMContentLoaded', () => {
            loadStudents(1);
        });

        // ---------- Next button ----------
        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // ---------- Previous button ----------
        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // ---------- Debounced search ----------
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);   // Always reset to page 1 when searching
            }, 300);
        });
    </script>
</x-layouts.app>