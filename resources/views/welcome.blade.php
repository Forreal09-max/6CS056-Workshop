@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <section class="my-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-12">
    <p class="mb-3 text-xs font-bold uppercase tracking-widest text-blue-700">Staff portal</p>
    <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">Training Institute</h1>
    @guest
        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-500">Log in or register to manage your courses and the instituteâ€™s student records.</p>
    @endguest
    @auth
        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-500">Welcome, {{ auth()->user()->name }}.</p>
        <ul class="mt-8 flex flex-col gap-3 sm:flex-row">
            <li><a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('courses.index') }}">{{ auth()->user()->isAdmin() ? 'All courses' : 'My courses' }}</a></li>
            <li><a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('students.index') }}">Student directory</a></li>
        </ul>
    @endauth
    </section>
@endsection
