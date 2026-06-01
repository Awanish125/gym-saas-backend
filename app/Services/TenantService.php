<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TenantService
{
    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Tenant
    {
        return DB::transaction(function () use ($data) {

            $tenant = Tenant::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'logo' => $data['logo'] ?? null,
                'status' => $data['status'] ?? 'ACTIVE',
                'subscription_status' => $data['subscription_status'] ?? 'ACTIVE',
            ]);

            User::query()->create([
                'tenant_id' => $tenant->id,
                'branch_id' => null,
                'name' => $data['owner_name'] ?? $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_GYM_OWNER,
                'is_active' => true,
            ]);

            return $tenant;
        });
    }
}