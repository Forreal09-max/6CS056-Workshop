@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="mx-auto my-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Create a staff account</h1>
    <form class="space-y-5" method="POST" action="{{ route('register.store') }}">
        @csrf
        <x-form-input name="name" label="Full name" autocomplete="name" required maxlength="255" />
        <x-form-input name="email" type="email" label="Email address" autocomplete="email" required maxlength="255" />
        <x-form-input name="password" type="password" label="Password (at least 8 characters)" autocomplete="new-password" required minlength="8" />
        <x-form-input name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />
        <button class="w-full inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" type="submit">Create account</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a class="font-semibold text-blue-700 underline-offset-4 hover:underline" href="{{ route('login') }}">Log in</a></p>
    </section>
@endsection
