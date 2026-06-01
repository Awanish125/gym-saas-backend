<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\SetupSuperAdminRequest;
use App\Http\Resources\AuthenticatedUserResource;
use App\Http\Resources\AuthTokenResource;
use App\Http\Resources\MessageResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function setupSuperAdmin(SetupSuperAdminRequest $request): JsonResponse
    {
        $resource = AuthTokenResource::make(
            $this->authService->setupSuperAdmin($request->validated()) + ['message' => 'Super admin created.']
        );

        return $resource->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $resource = AuthTokenResource::make(
            $this->authService->login($request->validated()) + ['message' => 'Logged in.']
        );

        return $resource->response();
    }

    public function me(Request $request): JsonResponse
    {
        return AuthenticatedUserResource::make(
            $this->authService->currentUser($request->user())
        )->response();
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return MessageResource::make(['message' => 'Logged out.'])->response();
    }
}
