<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\PersonalAccessTokenResult;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{
    /**
     * @param  array<string, mixed>  $data
     * @return array{user: User, token_type: string, expires_in: int, access_token: string}
     */
    public function setupSuperAdmin(array $data): array
    {
        if (User::query()->where('role', User::ROLE_SUPER_ADMIN)->exists()) {
            throw new HttpException(Response::HTTP_CONFLICT, 'Super admin already exists.');
        }

        $user = User::query()->create([
            'tenant_id' => null,
            'branch_id' => null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        return $this->issueToken($user, $data['device_name'] ?? null);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{user: User, token_type: string, expires_in: int, access_token: string}
     */
    public function login(array $data): array
    {
        $user = User::query()->where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            throw new HttpException(Response::HTTP_FORBIDDEN, 'Account is inactive.');
        }

        return $this->issueToken($user, $data['device_name'] ?? null);
    }

    public function currentUser(User $user): User
    {
        return $user->load(['tenant', 'branch']);
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->revoke();
    }

    /**
     * @return array{user: User, token_type: string, expires_in: int, access_token: string}
     */
    private function issueToken(User $user, ?string $deviceName): array
    {
        $this->ensurePersonalAccessClient();

        $token = $user->createToken(
            $deviceName ?: 'api-token',
            ['*']
        );

        return [
            'user' => $user,
            ...$this->tokenInfo($token),
        ];
    }

    /**
     * @return array{token_type: string, expires_in: int, access_token: string}
     */
    private function tokenInfo(PersonalAccessTokenResult $token): array
    {
        $expiresAt = $token->token->expires_at;

        return [
            'token_type' => 'Bearer',
            'expires_in' => $expiresAt->getTimestamp() - time(),
            'access_token' => $token->accessToken,
        ];
    }

    private function ensurePersonalAccessClient(): void
    {
        $clients = app(ClientRepository::class);

        try {
            $clients->personalAccessClient('users');
        } catch (RuntimeException) {
            $clients->createPersonalAccessGrantClient(
                config('app.name').' Personal Access Client',
                'users'
            );
        }
    }
}
