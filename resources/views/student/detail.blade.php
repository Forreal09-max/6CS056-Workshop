@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <section class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-8 break-words text-2xl font-bold tracking-tight sm:text-3xl">{{ $student->name }}</h1>
    <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">

    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Email</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $student->email }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Phone</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $student->phone }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Address</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $student->address ?? 'Not provided' }}</dd></div>
    <div class="min-w-0"><dt class="text-sm font-medium text-slate-500">Date of birth</dt><dd class="mt-1 break-words font-medium text-slate-900">{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd></div>

    </dl>
    <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row">
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('students.edit', $student) }}">Edit Student</a>
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('students.index') }}">Back to Students</a>
    </div>
    </section>
@endsection