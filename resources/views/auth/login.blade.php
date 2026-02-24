<!-- resources/views/auth/login.blade.php -->

@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Login</h4>
                </div>

                <div class="card-body">

                   <form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="Enter Email">

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Enter Password">

        @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Login Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </div>

</form>
                    <!-- Register Link -->
                    <div class="text-center mt-3">
                        Don't have an account?
                        <a href="{{ route('register') }}">Register</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection