@extends('layouts.app')
@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">New course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <table border="1" cellpadding="6">
        <thead>
            <tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Owner</th><th>Actions</th></tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>Rs. {{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->user->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            @csrf @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;          // debounce timer
        let courseController = null; // AbortController of the running request

        // Prevents saved text from being treated as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function showCourseMessage(message) {
            courseResults.innerHTML = `<tr><td colspan="6">${message}</td></tr>`;
        }

        async function searchCourses(search) {
            // Abort the previous request, then create a new controller
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            // Build the query string: ?search=...
            const params = new URLSearchParams({ search: search.trim() });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                // Handle server error responses (404, 500, ...)
                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    showCourseMessage('No courses found.');
                    return;
                }

                // Update the table with the returned data
                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is not a real error
                if (error.name === 'AbortError') {
                    return;
                }

                // Network failure or server error
                console.error(error);
                showCourseMessage('Could not load courses. Please try again.');
            }
        }

        // Debounce: wait 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            const value = this.value;

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses(value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${escapeHtml(course.owner)}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form method="POST" action="/courses/${course.id}" style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection