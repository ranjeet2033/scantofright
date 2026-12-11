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
        max-width: 520px;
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

    .password-input-wrap {
        position: relative;
    }

    .password-input-wrap .form-control-auth {
        padding-right: 42px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        padding: 4px 6px;
        cursor: pointer;
        line-height: 1;
    }

    .password-toggle-btn:hover {
        color: #0f172a;
    }

    .btn-auth-primary {
        background-color: #69b33a;
        border: 1px solid #69b33a;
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
        background-color: #55942d;
    }
</style>

<div class="auth-page-bg">
    <div class="container">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-card-header">
                    <h1 class="h5 fw-bold m-0 text-white">Reset Password</h1>
                    <div class="small text-white-50 mt-1">Enter your 6-digit verification code and choose a new password.</div>
                </div>

                <div class="auth-body">
                    @if(session('success'))
                        <div class="alert alert-success mb-3" style="font-size: 0.85rem;">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger mb-3" style="font-size: 0.85rem;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label-auth">Email Address *</label>
                            <input type="email" name="email" class="form-control-auth" value="{{ $email }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-auth">6-Digit Verification Code *</label>
                            <input type="text" name="code" class="form-control-auth" maxlength="6" placeholder="e.g. 123456" value="{{ old('code') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-auth">New Password (min 8 characters) *</label>
                            <div class="password-input-wrap">
                                <input type="password" id="reset-password" name="password" class="form-control-auth" required>
                                <button type="button" class="password-toggle-btn" aria-label="Show password" data-target="reset-password">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-auth">Confirm New Password *</label>
                            <div class="password-input-wrap">
                                <input type="password" id="reset-password-confirm" name="password_confirmation" class="form-control-auth" required>
                                <button type="button" class="password-toggle-btn" aria-label="Show password" data-target="reset-password-confirm">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-primary">Reset Password</button>
                    </form>

                    <div class="text-center mt-3 d-flex justify-content-between">
                        <a href="{{ route('password.request') }}" class="text-decoration-none small fw-semibold text-secondary">Resend Code</a>
                        <a href="{{ route('login') }}" class="text-decoration-none small fw-semibold text-primary">Back to Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.password-toggle-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-target'));
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    });
</script>
@endsection
