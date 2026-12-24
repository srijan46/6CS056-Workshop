@extends('layouts.app')
@section('content')
    <h1 class="mb-5 text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $course->description ?: 'No description provided.' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 font-semibold text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->user->name ?? '-' }}</dd>
            </div>
        </dl>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back</a>
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Edit Course</a>
        </div>
    </div>
@endsection