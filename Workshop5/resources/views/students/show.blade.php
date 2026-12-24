@extends('layouts.app')
@section('content')
    <h1>Student Details</h1>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone ?? 'Not available' }}</p>

    <a href="{{ route('students.edit', $student) }}">Edit Student</a>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection