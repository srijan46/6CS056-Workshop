@extends('layouts.app')
@section('content')
    <h1>{{ $course->name }}</h1>
    <p>{{ $course->description }}</p>
    <p>Duration: {{ $course->duration }}</p>
    <p>Owner: {{ $course->user->name ?? '-' }}</p>
    <a href="{{ route('courses.index') }}">Back</a>
@endsection