<?php

declare(strict_types=1);

use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'admin',    'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
});

// ─── Login ───────────────────────────────────────────────────────────────────

test('login page loads', function () {
    $this->get('/login')->assertStatus(200);
});

test('admin can log in and is redirected', function () {
    $admin = User::factory()->create(['password' => bcrypt('password')]);
    $admin->assignRole('admin');

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
         ->assertRedirect();

    $this->assertAuthenticatedAs($admin);
});

test('customer can log in', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);
    $user->assignRole('customer');

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
         ->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

test('wrong password is rejected', function () {
    $user = User::factory()->create(['password' => bcrypt('correct')]);

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
         ->assertSessionHasErrors('email');

    $this->assertGuest();
});

// ─── Role-gated routes ───────────────────────────────────────────────────────

test('unauthenticated user is redirected from /app/dashboard', function () {
    $this->get('/app/dashboard')->assertRedirect('/login');
});

test('unauthenticated user is redirected from /admin/dashboard', function () {
    $this->get('/admin/dashboard')->assertRedirect('/login');
});

test('customer cannot access admin routes', function () {
    $user = User::factory()->create();
    $user->assignRole('customer');

    $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
});

test('admin cannot access customer routes', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');

    // Admin visiting /app routes gets 403 (wrong role)
    $this->actingAs($user)->get('/app/dashboard')->assertForbidden();
});

// ─── Invitation flow ─────────────────────────────────────────────────────────

test('valid invitation token shows accept form', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $customer = Customer::factory()->create([
        'email'  => 'new@example.test',
        'status' => 'pending_invite',
    ]);

    $invitation = CustomerInvitation::create([
        'customer_id'      => $customer->id,
        'token'            => 'valid-token-123',
        'expires_at'       => now()->addDays(14),
        'sent_by_admin_id' => $admin->id,
    ]);

    $this->get('/invitation/valid-token-123')->assertStatus(200);
});

test('expired invitation token redirects to login with message', function () {
    $admin = User::factory()->create();
    $customer = Customer::factory()->create(['email' => 'exp@example.test', 'status' => 'pending_invite']);

    CustomerInvitation::create([
        'customer_id'      => $customer->id,
        'token'            => 'expired-token',
        'expires_at'       => now()->subDay(),
        'sent_by_admin_id' => $admin->id,
    ]);

    $this->get('/invitation/expired-token')->assertRedirect('/login');
});

test('accepting invitation creates user, assigns customer role, and activates customer', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $customer = Customer::factory()->create([
        'email'  => 'invite@example.test',
        'status' => 'pending_invite',
    ]);

    CustomerInvitation::create([
        'customer_id'      => $customer->id,
        'token'            => 'accept-token',
        'expires_at'       => now()->addDays(14),
        'sent_by_admin_id' => $admin->id,
    ]);

    $this->post('/invitation/accept-token/accept', [
        'name'                  => 'Ján Novák',
        'password'              => 'heslo123',
        'password_confirmation' => 'heslo123',
    ])->assertRedirect('/app/dashboard');

    $user = User::where('email', 'invite@example.test')->firstOrFail();
    expect($user->hasRole('customer'))->toBeTrue();
    expect($customer->fresh()->status)->toBe('active');
    expect($customer->fresh()->user_id)->toBe($user->id);
});

test('password shorter than 7 chars is rejected on invitation accept', function () {
    $admin = User::factory()->create();
    $customer = Customer::factory()->create(['email' => 'short@example.test', 'status' => 'pending_invite']);

    CustomerInvitation::create([
        'customer_id'      => $customer->id,
        'token'            => 'short-pw-token',
        'expires_at'       => now()->addDays(14),
        'sent_by_admin_id' => $admin->id,
    ]);

    $this->post('/invitation/short-pw-token/accept', [
        'name'                  => 'Test',
        'password'              => 'abc',
        'password_confirmation' => 'abc',
    ])->assertSessionHasErrors('password');
});
