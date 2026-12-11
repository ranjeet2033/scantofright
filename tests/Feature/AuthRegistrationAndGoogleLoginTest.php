<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthRegistrationAndGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_registration_rejects_invalid_indian_phone_number(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Aarav',
            'surname' => 'Sharma',
            'country' => 'India',
            'telephone' => '12345',
            'email' => 'aarav@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('telephone');
        $this->assertDatabaseMissing('users', ['email' => 'aarav@example.com']);
    }

    public function test_web_registration_accepts_and_normalizes_valid_indian_phone_number(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Aarav',
            'surname' => 'Sharma',
            'country' => 'India',
            'telephone' => '9876543210',
            'full_telephone' => '+919876543210',
            'email' => 'aarav@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'aarav@example.com',
            'country' => 'India',
            'phone' => '+919876543210',
            'status' => 'inactive',
        ]);

        // Unactivated user cannot login yet
        $this->post('/login', [
            'email' => 'aarav@example.com',
            'password' => 'Password123!',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Even with an existing session, an inactive customer cannot access /portal
        $customer = User::where('email', 'aarav@example.com')->firstOrFail();
        $this->actingAs($customer)->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        // Admin activates the account
        $admin = User::create([
            'name' => 'Admin Approver',
            'email' => 'approver@example.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->post(route('admin.clients.toggle-status', ['id' => $customer->id]))
            ->assertSessionHas('success');

        $this->post('/logout');

        // Activated user can now login
        $this->post('/login', [
            'email' => 'aarav@example.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_api_registration_requires_valid_indian_phone_when_country_is_india(): void
    {
        $invalid = $this->postJson('/api/register', [
            'name' => 'Priya Patel',
            'email' => 'priya@example.com',
            'country' => 'India',
            'phone' => '5123456789', // invalid: does not start with 6-9
            'password' => 'Password123!',
        ]);

        $invalid->assertStatus(422)->assertJsonValidationErrors('phone');

        $valid = $this->postJson('/api/register', [
            'name' => 'Priya Patel',
            'email' => 'priya@example.com',
            'country' => 'India',
            'phone' => '09876543210',
            'password' => 'Password123!',
        ]);

        $valid->assertStatus(201)
            ->assertJsonPath('pending_verification', true)
            ->assertJsonPath('data.access_token', null)
            ->assertJsonPath('data.user.phone', '+919876543210')
            ->assertJsonPath('data.user.status', 'inactive');

        // Unactivated user cannot login via API until admin activates
        $this->postJson('/api/login', [
            'email' => 'priya@example.com',
            'password' => 'Password123!',
        ])->assertStatus(403);
    }

    public function test_web_google_redirect_handles_missing_config_gracefully(): void
    {
        Config::set('services.google.client_id', null);
        Config::set('services.google.client_secret', null);

        $response = $this->get('/auth/google');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_web_google_oauth_callback_logs_in_verified_user(): void
    {
        Config::set('services.google.client_id', 'test-client-id');
        Config::set('services.google.client_secret', 'test-client-secret');
        Config::set('services.google.redirect', '/auth/google/callback');

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'email' => 'googleuser@example.com',
                'email_verified' => true,
                'name' => 'Google Tester',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'state-123'])
            ->get('/auth/google/callback?state=state-123&code=auth-code-xyz');

        // New Google user is created inactive and redirected to login for admin verification
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@example.com',
            'name' => 'Google Tester',
            'status' => 'inactive',
        ]);

        // Once admin activates, Google login succeeds
        User::where('email', 'googleuser@example.com')->update(['status' => 'active']);
        $loginRes = $this->withSession(['google_oauth_state' => 'state-456'])
            ->get('/auth/google/callback?state=state-456&code=auth-code-xyz');

        $loginRes->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_api_google_login_validates_audience_and_verified_email(): void
    {
        Config::set('services.google.client_id', 'expected-client-id');

        Http::fake([
            'https://oauth2.googleapis.com/tokeninfo*' => Http::sequence()
                ->push([
                    'aud' => 'wrong-client-id',
                    'email' => 'user@example.com',
                    'email_verified' => 'true',
                ], 200)
                ->push([
                    'aud' => 'expected-client-id',
                    'email' => 'user@example.com',
                    'email_verified' => 'false',
                ], 200)
                ->push([
                    'aud' => 'expected-client-id',
                    'email' => 'user@example.com',
                    'email_verified' => 'true',
                    'name' => 'Verified Google User',
                ], 200)
                ->push([
                    'aud' => 'expected-client-id',
                    'email' => 'user@example.com',
                    'email_verified' => 'true',
                    'name' => 'Verified Google User',
                ], 200),
        ]);

        // 1. Audience mismatch -> 401
        $this->postJson('/api/google-login', ['id_token' => 'token-1'])
            ->assertStatus(401);

        // 2. Unverified email -> 400
        $this->postJson('/api/google-login', ['id_token' => 'token-2'])
            ->assertStatus(400);

        // 3. Valid token for new user -> 403 pending admin verification
        $this->postJson('/api/google-login', ['id_token' => 'token-3'])
            ->assertStatus(403)
            ->assertJsonPath('pending_verification', true);

        // 4. Once admin activates -> 200 + Sanctum token
        User::where('email', 'user@example.com')->update(['status' => 'active']);
        $this->postJson('/api/google-login', ['id_token' => 'token-3'])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'user@example.com');
    }
}
