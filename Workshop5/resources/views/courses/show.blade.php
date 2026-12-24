@extends('layouts.app')
@section('content')
    <h1>{{ $course->name }}</h1>
    <p>{{ $course->description }}</p>
    <p>Duration: {{ $course->duration }}</p>
    <p>Fee: Rs. {{ number_format($course->fee, 2) }}</p>
    <p>Difficulty: {{ $course->difficulty }}</p>
    <p>Owner: {{ $course->user->name ?? '-' }}</p>
    <a href="{{ route('courses.index') }}">Back</a>
@endsection