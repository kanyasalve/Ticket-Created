<!-- resources/views/auth/register.blade.php -->

@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Register</h4>
                </div>

                <div class="card-body">

                 <form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text"
               name="name"
               value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Enter Name">

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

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

    <!-- Role -->
    <div class="mb-3">
        <label class="form-label">Select Role</label>
        <select name="role"
                class="form-select @error('role') is-invalid @enderror">
            <option value="">-- Select Role --</option>
            <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
        </select>

        @error('role')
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

    <!-- Confirm Password -->
    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password"
               name="password_confirmation"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Confirm Password">
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            Register
        </button>
    </div>

</form>

                    <div class="text-center mt-3">
                        Already have an account?
                        <a href="{{ route('login') }}">Login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection