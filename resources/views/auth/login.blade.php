@extends('layouts.app')
@section('title', 'Login — MODA')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="section-title text-center mb-2">Welcome Back</h1>
            <p class="text-center text-muted mb-4" style="font-size:0.88rem">Sign in to your MODA account</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                @if($errors->any())
                <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control border-dark rounded-0" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control border-dark rounded-0" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:0.85rem">Remember me</label>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">Sign In</button>
            </form>
            <p class="text-center mt-4" style="font-size:0.88rem">
                Don't have an account? <a href="{{ route('register') }}" class="text-dark fw-bold">Create one</a>
            </p>
        </div>
    </div>
</div>
@endsection
