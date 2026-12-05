@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create a staff account</h1>
    <form class="auth-form" method="POST" action="{{ route('register.store') }}">
        @csrf
        <x-form-input name="name" label="Full name" autocomplete="name" required maxlength="255" />
        <x-form-input name="email" type="email" label="Email address" autocomplete="email" required maxlength="255" />
        <x-form-input name="password" type="password" label="Password (at least 8 characters)" autocomplete="new-password" required minlength="8" />
        <x-form-input name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />
        <button type="submit">Create account</button>
    </form>
    <p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection
