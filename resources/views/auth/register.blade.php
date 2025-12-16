@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg" style="max-width: 450px; width: 100%; border-radius: 20px; overflow: hidden;">
        
        <div class="card-header text-center py-4" style="background-color: #6f4e37;">
            <img src="{{ asset('storage/images/coffee-logo.png') }}" width="100">

            <h3 class="text-white mb-0">Create an Account</h3>
            <small class="text-light">Join our Coffee Shop Community</small>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Full Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" 
                        class="form-control @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" 
                        class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" 
                        class="form-control @error('password') is-invalid @enderror"
                        name="password" required>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" 
                        class="form-control" 
                        name="password_confirmation" required>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-coffee w-100 mb-3">
                    Register
                </button>
            </form>

            <p class="text-center text-muted mt-3">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-decoration-none text-brown fw-bold">Login</a>
            </p>
        </div>

    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

    body {
        font-family: 'Montserrat', sans-serif;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
            url('{{ asset("images/coffee-bg.jpg") }}') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
    }

    .card {
        background: rgba(255,255,255,0.95);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    .form-control:focus {
        border-color: #6f4e37;
        box-shadow: 0 0 0 0.2rem rgba(111,78,55,0.25);
    }

    .btn-coffee {
        background-color: #6f4e37;
        color: #fff;
        font-weight: 600;
        border-radius: 50px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-coffee:hover {
        background-color: #593d2b;
        transform: translateY(-2px);
    }

    .text-brown {
        color: #6f4e37 !important;
    }
</style>
@endsection
