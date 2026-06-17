@extends('templates.auth')

@section('title', 'Login | KSM Dashboard')
@section('heading', 'Login to your dashboard')

@section('content')
    <p class="text-muted mb-4">Sign in with your email and password to open the finance dashboard.</p>

    <form method="POST" action="{{ route('login') }}" class="vstack gap-3">
        @csrf

        <div>
            <label class="form-label" for="email">Email address</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>

        <div>
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label" for="password">Password</label>
                <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <input id="password" class="form-control form-control-lg" type="password" name="password" autocomplete="current-password" required>
        </div>

        <div class="form-check">
            <input id="remember" class="form-check-input" type="checkbox" name="remember">
            <label class="form-check-label" for="remember">Keep me signed in</label>
        </div>

        <button class="btn btn-primary btn-lg rounded-pill" type="submit">Login and open dashboard</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        New here? <a href="{{ route('register') }}">Create an account</a>
    </p>
@endsection
