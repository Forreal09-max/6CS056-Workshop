@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <section class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-8 break-words text-2xl font-bold tracking-tight sm:text-3xl">{{ $course->name }}</h1>
    <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">

    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Description</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $course->description ?? 'Not provided' }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Duration</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $course->duration }} weeks</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Fee</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ number_format($course->fee, 2) }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Difficulty</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $course->difficulty }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Active</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>

    </dl>
    <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row">
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('courses.edit', $course) }}">Edit Course</a>
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
    </section>
@endsection