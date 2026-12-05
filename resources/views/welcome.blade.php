@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <h1>Training Institute</h1>
    @guest
        <p>Log in or register to manage your courses and the institute’s student records.</p>
    @endguest
    @auth
        <p>Welcome, {{ auth()->user()->name }}.</p>
        <ul>
            <li><a href="{{ route('courses.index') }}">{{ auth()->user()->isAdmin() ? 'All courses' : 'My courses' }}</a></li>
            <li><a href="{{ route('students.index') }}">Student directory</a></li>
        </ul>
    @endauth
@endsection
