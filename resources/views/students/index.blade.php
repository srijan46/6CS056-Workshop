@extends('layouts.app')
@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">New student</a>
    <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        @forelse ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="{{ route('students.edit', $student) }}">Edit</a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No students yet.</td></tr>
        @endforelse
    </table>
@endsection