<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PhoneValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status !== 'active') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is pending admin verification or has been deactivated. Please contact support.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            
            // Redirect to intended page if stored, otherwise default to dashboard
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            return redirect()->intended(route('customer.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        if ($request->has('first_name')) {
            $request->merge([
                'name' => trim($request->input('first_name') . ' ' . $request->input('surname'))
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'country' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'max:50'],
            'full_telephone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $rawPhone = !empty($validated['full_telephone']) ? $validated['full_telephone'] : $validated['telephone'];

        if (PhoneValidator::isIndia($validated['country'])) {
            $normalizedPhone = PhoneValidator::normalizeIndianPhone($rawPhone);
            if ($normalizedPhone === null) {
                return back()
                    ->withErrors(['telephone' => 'Please enter a valid 10-digit Indian mobile number (e.g., +91 9876543210).'])
                    ->withInput();
            }
            $phoneToStore = $normalizedPhone;
        } else {
            $phoneToStore = trim($rawPhone);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $phoneToStore,
            'country' => $validated['country'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer', // Always default new registrations to customer
            'status' => 'inactive', // Requires admin verification & activation
        ]);

        return redirect()->route('login')->with(
            'success',
            'Registration successful! Your account is pending Admin verification. You can sign in once an administrator activates your account.'
        );
    }

    public function redirectToGoogle(Request $request)
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google login is not configured yet. Please set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env.',
            ]);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $redirectUri = url(config('services.google.redirect', '/auth/google/callback'));
        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        if (empty($expectedState) || !hash_equals($expectedState, (string) $request->query('state'))) {
            return redirect()->route('login')->withErrors([
                'email' => 'Invalid Google OAuth state. Please try again.',
            ]);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google login was cancelled or failed: ' . $request->query('error'),
            ]);
        }

        $code = $request->query('code');
        if (empty($code)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Authorization code was not received from Google.',
            ]);
        }

        $redirectUri = url(config('services.google.redirect', '/auth/google/callback'));
        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        if ($tokenResponse->failed() || empty($tokenResponse->json('access_token'))) {
            return redirect()->route('login')->withErrors([
                'email' => 'Failed to authenticate with Google. Please try again.',
            ]);
        }

        $userResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if ($userResponse->failed()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Could not fetch profile information from Google.',
            ]);
        }

        $googleUser = $userResponse->json();
        $email = $googleUser['email'] ?? null;
        $emailVerified = filter_var($googleUser['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (!$email || !$emailVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your Google account does not have a verified email address.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            User::create([
                'name' => $googleUser['name'] ?? 'Google User',
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'role' => 'customer',
                'status' => 'inactive',
            ]);

            return redirect()->route('login')->with(
                'success',
                'Account created via Google! Your account is pending Admin verification. You can sign in once activated.'
            );
        }

        if ($user->status !== 'active') {
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is pending admin verification or has been deactivated. Please contact support.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return $user->role === 'admin'
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('customer.dashboard'));
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'No account found with this email address.',
        ]);

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $validated['email']],
            ['token' => Hash::make($code), 'created_at' => now()]
        );

        try {
            Mail::raw(
                "Your Scan2Freight password reset verification code is: {$code}\n\nThis code expires in 60 minutes.",
                function ($message) use ($validated) {
                    $message->to($validated['email'])->subject('Scan2Freight Password Reset Code');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Web password reset mail send failed: ' . $e->getMessage());
        }

        $notice = 'A 6-digit verification code has been sent to your email address.';
        if (config('app.debug') || config('mail.default') === 'log') {
            $notice .= " (Dev Code: {$code})";
        }

        return redirect()
            ->route('password.reset', ['email' => $validated['email']])
            ->with('success', $notice);
    }

    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', [
            'email' => $request->query('email', old('email', '')),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (!$record || !Hash::check($validated['code'], $record->token)) {
            return back()
                ->withErrors(['code' => 'Invalid verification code.'])
                ->withInput($request->only('email'));
        }

        if ($record->created_at && \Carbon\Carbon::parse($record->created_at)->diffInMinutes(now()) > 60) {
            DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();
            return back()
                ->withErrors(['code' => 'Verification code has expired. Please request a new one.'])
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')->with('success', 'Your password has been reset successfully. You can now sign in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
