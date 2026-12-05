@extends('layouts.app')

@section('title', 'Staff login')

@section('content')
    <h1>Staff login</h1>
    <form class="auth-form" method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-form-input name="email" type="email" label="Email address" autocomplete="email" required />
        <x-form-input name="password" type="password" label="Password" autocomplete="current-password" required />
        <button type="submit">Log in</button>
    </form>
    <p>New to the institute? <a href="{{ route('register') }}">Create a staff account</a></p>
@endsection
