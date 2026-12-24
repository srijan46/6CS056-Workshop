@extends('layouts.app')
@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">New course</a>
    <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Duration</th><th>Owner</th><th>Actions</th></tr>
        @forelse ($courses as $course)
            <tr>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->user->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No courses yet.</td></tr>
        @endforelse
    </table>
@endsection