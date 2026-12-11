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
        max-width: 540px;
        margin: 0 auto;
    }

    /* Social Profile Styling */
    .social-card {
        background: #ffffff;
        border: 1px solid #dcdde1;
        border-radius: 4px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .social-header {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        padding: 12px;
        text-align: center;
        text-transform: none;
    }

    .social-btn {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: #ffffff;
        color: #004d4d;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .social-btn:hover {
        background-color: #f8fafc;
        border-color: #94a3b8;
        color: #008080;
    }

    /* Main Tabbed Card */
    .auth-card {
        background: #ffffff;
        border: 1px solid #dcdde1;
        border-radius: 4px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .auth-tabs {
        display: flex;
        border-bottom: 1px solid #e2e8f0;
    }

    .auth-tab {
        flex: 1;
        text-align: center;
        padding: 16px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
    }

    .auth-tab.active {
        background-color: #007bff;
        color: #ffffff !important;
    }

    .auth-tab.inactive {
        background-color: #f8fafc;
        color: #475569 !important;
    }

    .auth-tab.inactive:hover {
        background-color: #f1f5f9;
        color: #008080 !important;
    }

    /* Form Fields */
    .auth-body {
        padding: 30px;
    }

    .form-label-auth {
        font-size: 0.85rem;
        font-weight: 700;
        color: #008080;
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-control-auth {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 0.9rem;
        color: #334155;
        width: 100%;
        transition: border-color 0.15s;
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

    /* Primary Buttons */
    .btn-auth-signin {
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
        transition: background-color 0.2s;
        margin-top: 15px;
    }

    .btn-auth-signin:hover {
        background-color: #0a4080;
    }

    .auth-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 0.88rem;
        line-height: 1.5;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }

    .auth-notice-icon {
        font-size: 1.15rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .auth-notice-title {
        font-weight: 700;
        font-size: 0.92rem;
        margin-bottom: 2px;
    }

    .auth-notice-pending {
        background-color: #fffbeb;
        border: 1px solid #fcd34d;
        color: #92400e;
    }

    .auth-notice-pending .auth-notice-icon {
        color: #d97706;
    }

    .auth-notice-success {
        background-color: #ecfdf5;
        border: 1px solid #6ee7b7;
        color: #065f46;
    }

    .auth-notice-success .auth-notice-icon {
        color: #059669;
    }

    .auth-notice-error {
        background-color: #fef2f2;
        border: 1px solid #fca5a5;
        color: #991b1b;
    }

    .auth-notice-error .auth-notice-icon {
        color: #dc2626;
    }
</style>

<div class="auth-page-bg">
    <div class="container">
        <div class="auth-container">
            
            @if(session('success'))
                @php
                    $isPendingNotice = str_contains(strtolower(session('success')), 'pending') || str_contains(strtolower(session('success')), 'verification');
                @endphp
                <div class="auth-notice {{ $isPendingNotice ? 'auth-notice-pending' : 'auth-notice-success' }}" role="alert">
                    <i class="fas {{ $isPendingNotice ? 'fa-clock' : 'fa-check-circle' }} auth-notice-icon"></i>
                    <div>
                        <div class="auth-notice-title">{{ $isPendingNotice ? 'Account Pending Admin Approval' : 'Success' }}</div>
                        <div>{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            {{-- Social Card (Google login disabled)
            <div class="social-card">
                <div class="social-header">Continue with a social profile</div>
                <div class="card-body p-3">
                    <div class="row g-2 justify-content-center">
                        <div class="col-4">
                            <a href="{{ route('auth.google') }}" class="social-btn">
                                <i class="fab fa-google" style="color: #ea4335; font-size: 0.95rem;"></i>
                                Google
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            --}}

            <!-- Tabbed Auth Card -->
            <div class="auth-card">
                <div class="auth-tabs">
                    <a href="{{ route('login') }}" class="auth-tab active">SIGN IN</a>
                    <a href="{{ route('register') }}" class="auth-tab inactive">CREATE ACCOUNT</a>
                </div>
                
                <div class="auth-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        @if($errors->any())
                            @php
                                $errMsg = $errors->first();
                                $isPendingErr = str_contains(strtolower($errMsg), 'pending') || str_contains(strtolower($errMsg), 'verification');
                            @endphp
                            <div class="auth-notice {{ $isPendingErr ? 'auth-notice-pending' : 'auth-notice-error' }}" role="alert">
                                <i class="fas {{ $isPendingErr ? 'fa-user-clock' : 'fa-exclamation-circle' }} auth-notice-icon"></i>
                                <div>
                                    @if($isPendingErr)
                                        <div class="auth-notice-title">Verification Required</div>
                                    @endif
                                    <div>{{ $errMsg }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label-auth">Email Address</label>
                            <input type="email" name="email" class="form-control-auth" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-auth">
                                <span>Password</span>
                                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none" style="font-weight: 500; font-size: 0.8rem;">Forgotten your password?</a>
                            </label>
                            <div class="password-input-wrap">
                                <input type="password" id="login-password" name="password" class="form-control-auth" required>
                                <button type="button" class="password-toggle-btn" aria-label="Show password" data-target="login-password">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-signin">
                            SIGN IN
                        </button>
                    </form>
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


