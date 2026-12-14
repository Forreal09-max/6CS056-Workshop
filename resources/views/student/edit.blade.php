@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <section class="mx-auto w-full max-w-2xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight sm:text-3xl">Edit Student</h1>

    <form class="space-y-5" method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        @include('student._form', ['student' => $student])

        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">
        <button class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" type="submit">Update Student</button>
        <a class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>
    </form>
    </section>
@endsection