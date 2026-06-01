<?php

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;

uses(RefreshDatabase::class);

it('sets up the first super admin with a uuid id and token', function (): void {
    $response = $this->postJson('/api/auth/setup-super-admin', [
        'name' => 'Platform Admin',
        'email' => 'admin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'device_name' => 'tests',
    ]);

    $response->assertCreated()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.role', User::ROLE_SUPER_ADMIN)
        ->assertJsonPath('user.tenant_id', null)
        ->assertJsonPath('user.branch_id', null)
        ->assertJsonStructure(['token_type', 'expires_in', 'access_token', 'user' => ['id', 'name', 'email', 'role']]);

    expect(Str::isUuid($response->json('user.id')))->toBeTrue();
    expect($response->json('expires_in'))->toBeGreaterThan(0);
    expect(substr_count($response->json('access_token'), '.'))->toBe(2);

    $this->assertDatabaseHas('users', [
        'email' => 'admin@example.com',
        'role' => User::ROLE_SUPER_ADMIN,
        'tenant_id' => null,
        'branch_id' => null,
        'deleted_at' => null,
    ]);

    $this->assertDatabaseHas('oauth_access_tokens', [
        'user_id' => $response->json('user.id'),
        'name' => 'tests',
        'revoked' => false,
    ]);

    $this->assertDatabaseHas('oauth_clients', [
        'provider' => 'users',
        'name' => config('app.name').' Personal Access Client',
    ]);
});

it('rejects first super admin setup after one already exists', function (): void {
    User::factory()->create([
        'email' => 'admin@example.com',
        'role' => User::ROLE_SUPER_ADMIN,
    ]);

    $this->postJson('/api/auth/setup-super-admin', [
        'name' => 'Second Admin',
        'email' => 'second@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertConflict();
});

it('authenticates and revokes a real passport bearer token', function (): void {
    User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password123',
        'role' => User::ROLE_SUPER_ADMIN,
    ]);

    $login = $this->postJson('/api/auth/login', [
        'email' => 'admin@example.com',
        'password' => 'password123',
        'device_name' => 'tests',
    ])->assertOk();

    $headers = [
        'Authorization' => 'Bearer '.$login->json('access_token'),
    ];

    $this->withHeaders($headers)
        ->getJson('/api/auth/me')
        ->assertOk()
        ->assertJsonPath('user.email', 'admin@example.com');

    $this->withHeaders($headers)
        ->postJson('/api/auth/logout')
        ->assertOk()
        ->assertJsonPath('message', 'Logged out.');

    $this->assertDatabaseHas('oauth_access_tokens', [
        'user_id' => $login->json('user.id'),
        'name' => 'tests',
        'revoked' => true,
    ]);
});

it('lets a super admin create a tenant', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

    Passport::actingAs($admin);

    $response = $this->postJson('/api/tenants', [
        'name' => 'Downtown Gym',
        'email' => 'owner@downtowngym.test',
        'phone' => '9876543210',
    ]);

    $response->assertCreated()
        ->assertJsonPath('tenant.name', 'Downtown Gym')
        ->assertJsonPath('tenant.status', 'ACTIVE')
        ->assertJsonPath('tenant.subscription_status', 'ACTIVE');

    expect(Str::isUuid($response->json('tenant.id')))->toBeTrue();

    $this->assertDatabaseHas('tenants', [
        'email' => 'owner@downtowngym.test',
        'deleted_at' => null,
    ]);
});

it('blocks non super admins from creating tenants', function (): void {
    $tenant = Tenant::query()->create([
        'name' => 'Existing Gym',
        'email' => 'existing@gym.test',
    ]);

    $owner = User::factory()->create([
        'tenant_id' => $tenant->id,
        'role' => User::ROLE_GYM_OWNER,
    ]);

    Passport::actingAs($owner);

    $this->postJson('/api/tenants', [
        'name' => 'Blocked Gym',
        'email' => 'blocked@gym.test',
    ])->assertForbidden();

    $this->assertDatabaseMissing('tenants', [
        'email' => 'blocked@gym.test',
    ]);
});
