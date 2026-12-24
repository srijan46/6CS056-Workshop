@extends('layouts.app')
@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Add Student</a>
    </div>

    <div class="mb-5">
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Phone</th>
                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center justify-end gap-3">
        <button type="button" id="student-previous" disabled
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentTimeout;

        // Prevents saved text from being treated as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="/students/${student.id}" class="mr-2 font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/students/${student.id}/edit" class="mr-2 font-medium text-gray-700 hover:text-gray-900">Edit</a>
                            <form method="POST" action="/students/${student.id}" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer font-medium text-red-700 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const tableBody = document.querySelector('#student-table-body');

            // Current search value
            const search = document.querySelector('#student-search').value.trim();

            // Abort the previous request, then create a new controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            // URL: /students/data?search=john&page=1
            const params = new URLSearchParams({ search: search, page: page });

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render students
                tableBody.innerHTML = renderStudents(data);

                // Update pagination state and controls
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                // A cancelled request is not a real error
                if (error.name === 'AbortError') {
                    return;
                }

                // Genuine request error
                console.error(error);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">Could not load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        // Load the first page on initial page load
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search: always starts from page 1
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentTimeout);

            studentTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection