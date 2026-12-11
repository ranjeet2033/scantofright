<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_reset_forgotten_password_via_web_flow(): void
    {
        $customer = User::create([
            'name' => 'Customer Reset',
            'email' => 'cust-reset@example.com',
            'password' => Hash::make('OldPassword1!'),
            'role' => 'customer',
            'status' => 'active',
        ]);

        $this->get(route('password.request'))->assertStatus(200);

        $this->post(route('password.email'), ['email' => $customer->email])
            ->assertRedirect(route('password.reset', ['email' => $customer->email]));

        // Overwrite token with a known 6-digit code to verify reset flow
        DB::table('password_reset_tokens')->where('email', $customer->email)->update([
            'token' => Hash::make('654321'),
            'created_at' => now(),
        ]);

        $this->post(route('password.update'), [
            'email' => $customer->email,
            'code' => '654321',
            'password' => 'NewPassword1!',
            'password_confirmation' => 'NewPassword1!',
        ])->assertRedirect(route('login'));

        $customer->refresh();
        $this->assertTrue(Hash::check('NewPassword1!', $customer->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $customer->email]);
    }

    public function test_admin_can_reset_forgotten_password_and_rejects_invalid_code(): void
    {
        $admin = User::create([
            'name' => 'Admin Reset',
            'email' => 'admin-reset@example.com',
            'password' => Hash::make('OldAdmin1!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->post(route('password.email'), ['email' => $admin->email])
            ->assertRedirect(route('password.reset', ['email' => $admin->email]));

        DB::table('password_reset_tokens')->where('email', $admin->email)->update([
            'token' => Hash::make('112233'),
            'created_at' => now(),
        ]);

        // Wrong code rejected
        $this->post(route('password.update'), [
            'email' => $admin->email,
            'code' => '999999',
            'password' => 'NewAdmin1!',
            'password_confirmation' => 'NewAdmin1!',
        ])->assertSessionHasErrors('code');

        // Correct code succeeds
        $this->post(route('password.update'), [
            'email' => $admin->email,
            'code' => '112233',
            'password' => 'NewAdmin1!',
            'password_confirmation' => 'NewAdmin1!',
        ])->assertRedirect(route('login'));

        $admin->refresh();
        $this->assertTrue(Hash::check('NewAdmin1!', $admin->password));
    }

    public function test_logged_in_admin_and_customer_can_update_their_passwords(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust-pw@example.com',
            'password' => Hash::make('StartPass1!'),
            'role' => 'customer',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin-pw@example.com',
            'password' => Hash::make('StartAdmin1!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Customer change password
        $this->actingAs($customer)->post(route('customer.profile.password'), [
            'current_password' => 'StartPass1!',
            'password' => 'UpdatedCust1!',
            'password_confirmation' => 'UpdatedCust1!',
        ])->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('UpdatedCust1!', $customer->password));

        // Admin change password
        $this->actingAs($admin)->post(route('admin.system.password'), [
            'current_password' => 'StartAdmin1!',
            'password' => 'UpdatedAdmin1!',
            'password_confirmation' => 'UpdatedAdmin1!',
        ])->assertSessionHas('success');

        $admin->refresh();
        $this->assertTrue(Hash::check('UpdatedAdmin1!', $admin->password));
    }

    public function test_admin_sees_client_phone_and_country_and_can_reset_client_password(): void
    {
        $customer = User::create([
            'name' => 'Vikram Singh',
            'email' => 'vikram@example.com',
            'phone' => '+919876543210',
            'country' => 'India',
            'password' => Hash::make('OldCustPass1!'),
            'role' => 'customer',
            'status' => 'inactive',
        ]);

        $admin = User::create([
            'name' => 'Admin Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('AdminPass1!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('admin.clients.list'))
            ->assertStatus(200)
            ->assertSee('+919876543210')
            ->assertSee('India');

        $this->actingAs($admin)->post(route('admin.clients.reset-password', ['id' => $customer->id]), [
            'password' => 'ResetByAdmin1!',
            'password_confirmation' => 'ResetByAdmin1!',
        ])->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('ResetByAdmin1!', $customer->password));
    }
}
