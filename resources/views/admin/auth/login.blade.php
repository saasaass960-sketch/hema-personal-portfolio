
@extends('layouts.admin-auth')

@section('title', 'Admin Login')

@section('extra-styles')

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .login-button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: white;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-button:hover {
        background: #1d4ed8;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 22px;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link:hover {
        color: #2563eb;
    }

    @media (max-width: 480px) {
        .auth-card {
            padding: 28px 22px;
        }
    }

@endsection

@section('content')

<div class="auth-container">

    <div class="auth-card">

        <div class="brand">
            <h1>Portfolio Admin</h1>
            <p>Sign in to manage your portfolio</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                >

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="login-button">
                Sign In
            </button>

        </form>

        <a href="{{ route('home') }}" class="back-link">
            ← Back to Website
        </a>

    </div>

</div>

@endsection
