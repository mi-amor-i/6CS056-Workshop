
<x-layouts.app title="Courses">
    <h1>Courses</h1>
    
    <div class="form-group">
    <label for="course-search">Search Courses</label>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
    </div>

    <a href="{{ route('courses.create') }}" class="btn">+ Create Course</a>


    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Code</th><th>Credits</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->credits }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}" class="btn">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No courses yet.</td></tr>
            @endforelse
        </tbody>
    </table>


    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${course.name}</td>
                    <td>${course.code}</td>
                    <td>${course.credits}</td>
                    <td>
                        <a href="/courses/${course.id}" class="btn">View</a>
                        <a href="/courses/${course.id}/edit" class="btn">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form"
                            onSubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            // Abort previous request
            if (courseController) courseController.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });
            const url = `/courses/search?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) throw new Error(`Server error: ${response.status}`);

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="5">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error('Search failed:', error);
                courseResults.innerHTML = `<tr><td colspan="5">Something went wrong.</td></tr>`;
            }
        }

        // Debounced input
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
</x-layouts.app>