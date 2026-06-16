@extends('templates.auth')

@section('title', 'Reset Password | KSM Dashboard')
@section('heading', 'Choose a new password')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="vstack gap-3">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="form-label" for="email">Email address</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email', $request->email) }}" autocomplete="email" required autofocus>
        </div>

        <div>
            <label class="form-label" for="password">New password</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" autocomplete="new-password" required>
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" class="form-control form-control-lg" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <button class="btn btn-primary btn-lg rounded-pill" type="submit">Reset password</button>
    </form>
@endsection
