@extends('layouts.app')

@section('content')
<style>
    .auth-page-bg {
        background-color: #f4f7f9;
        min-height: calc(100vh - 100px);
        padding: 50px 0;
        font-family: 'Inter', sans-serif;
    }

    .auth-container {
        max-width: 500px;
        margin: 0 auto;
    }

    .auth-card {
        background: #ffffff;
        border: 1px solid #dcdde1;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .auth-card-header {
        background-color: #0d52a1;
        color: #ffffff;
        padding: 18px 24px;
    }

    .auth-body {
        padding: 28px;
    }

    .form-label-auth {
        font-size: 0.85rem;
        font-weight: 700;
        color: #008080;
        margin-bottom: 6px;
        display: block;
    }

    .form-control-auth {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 0.9rem;
        color: #334155;
        width: 100%;
    }

    .form-control-auth:focus {
        border-color: #007bff;
        outline: none;
    }

    .btn-auth-primary {
        background-color: #0d52a1;
        border: 1px solid #0d52a1;
        color: #ffffff;
        font-weight: 700;
        padding: 12px;
        width: 100%;
        border-radius: 4px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-auth-primary:hover {
        background-color: #0a4080;
    }
</style>

<div class="auth-page-bg">
    <div class="container">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-card-header">
                    <h1 class="h5 fw-bold m-0 text-white">Forgot Password</h1>
                    <div class="small text-white-50 mt-1">Enter your registered Admin or Customer email to receive a 6-digit reset code.</div>
                </div>

                <div class="auth-body">
                    @if(session('success'))
                        <div class="alert alert-success mb-3" style="font-size: 0.85rem;">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger mb-3" style="font-size: 0.85rem;">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label-auth">Email Address *</label>
                            <input type="email" name="email" class="form-control-auth" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                        </div>

                        <button type="submit" class="btn-auth-primary">Send Verification Code</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-decoration-none small fw-semibold text-primary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Sign In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
