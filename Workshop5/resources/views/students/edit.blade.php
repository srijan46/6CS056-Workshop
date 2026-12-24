@extends('layouts.app')
@section('content')
    <h1>Edit student</h1>
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf @method('PUT')
        @include('students._form')
    </form>
@endsection