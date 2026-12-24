@extends('layouts.app')
@section('content')
    <h1>New course</h1>
    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        @include('courses._form')
    </form>
@endsection