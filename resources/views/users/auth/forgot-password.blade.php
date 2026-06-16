@extends('templates.auth')

@section('title', 'Forgot Password | KSM Dashboard')
@section('heading', 'Reset your password')

@section('content')
    <p class="text-muted mb-4">Enter your email address and Fortify will send a secure password reset link.</p>

    <form method="POST" action="{{ route('password.email') }}" class="vstack gap-3">
        @csrf

        <div>
            <label class="form-label" for="email">Email address</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>

        <button class="btn btn-primary btn-lg rounded-pill" type="submit">Email reset link</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Remembered it? <a href="{{ route('login') }}">Back to login</a>
    </p>
@endsection
