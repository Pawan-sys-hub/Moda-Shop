@extends('layouts.app')
@section('title', 'Create Account — MODA')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="section-title text-center mb-2">Create Account</h1>
            <p class="text-center text-muted mb-4" style="font-size:0.88rem">Join MODA for an elevated fashion experience</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                @if($errors->any())
                <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control border-dark rounded-0" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control border-dark rounded-0" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone <span class="text-muted fw-normal"></span></label>
                    <input type="text" name="phone" class="form-control border-dark rounded-0" value="{{ old('phone') }}" required>
                
            </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control border-dark rounded-0" required minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control border-dark rounded-0" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">Create Account</button>
            </form>
            <p class="text-center mt-4" style="font-size:0.88rem">
                Already have an account? <a href="{{ route('login') }}" class="text-dark fw-bold">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
