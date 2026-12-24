@extends('layouts.app')
@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf @method('PUT')
            @include('students._form')
        </form>
    </div>
@endsection