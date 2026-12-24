@extends('layouts.app')
@section('content')
    <h1>Edit course</h1>
    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf @method('PUT')
        @include('courses._form')
    </form>
@endsection