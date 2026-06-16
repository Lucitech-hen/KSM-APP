@extends('templates.auth')

@section('title', 'Confirm Password | KSM Dashboard')
@section('heading', 'Confirm your password')

@section('content')
    <p class="text-muted mb-4">For your security, confirm your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="vstack gap-3">
        @csrf

        <div>
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" autocomplete="current-password" required autofocus>
        </div>

        <button class="btn btn-primary btn-lg rounded-pill" type="submit">Confirm password</button>
    </form>
@endsection
