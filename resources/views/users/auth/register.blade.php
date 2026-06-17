@extends('templates.auth')

@section('title', 'Register | KSM Dashboard')
@section('heading', 'Create your account')

@section('content')
    <p class="text-muted mb-4">Register a user account to access the Bootstrap dashboard and money-management views.</p>

    <form method="POST" action="{{ route('register') }}" class="vstack gap-3">
        @csrf

        <div>
            <label class="form-label" for="name">Full name</label>
            <input id="name" class="form-control form-control-lg" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
        </div>

        <div>
            <label class="form-label" for="email">Email address</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>

        <div>
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" autocomplete="new-password" required>
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" class="form-control form-control-lg" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <button class="btn btn-primary btn-lg rounded-pill" type="submit">Create account</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Already registered? <a href="{{ route('login') }}">Login</a>
    </p>
@endsection
