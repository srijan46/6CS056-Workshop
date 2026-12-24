@extends('layouts.app')
@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage course records.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Add Course</a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Duration</th>
                        <th class="px-4 py-3 text-left font-semibold">Fee</th>
                        <th class="px-4 py-3 text-left font-semibold">Difficulty</th>
                        <th class="px-4 py-3 text-left font-semibold">Owner</th>
                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="mr-2 font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="mr-2 font-medium text-gray-700 hover:text-gray-900">Edit</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cursor-pointer font-medium text-red-700 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
            courseResults.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">${message}</td></tr>`;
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
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.duration)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.owner)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="mr-2 font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-2 font-medium text-gray-700 hover:text-gray-900">Edit</a>
                        <form method="POST" action="/courses/${course.id}" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer font-medium text-red-700 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection