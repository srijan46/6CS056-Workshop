@extends('layouts.app')
@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">New student</a>

    <p>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
        >
    </p>

    <table border="1" cellpadding="6">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form method="POST" action="/students/${student.id}" style="display:inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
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
                        <td colspan="5">Could not load students. Please try again.</td>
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