<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\StoreTenantRequest;
use App\Http\Resources\TenantCreatedResource;
use App\Services\TenantService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TenantController extends Controller
{
    public function __construct(private readonly TenantService $tenantService) {}

    public function store(StoreTenantRequest $request): JsonResponse
    {
        $resource = TenantCreatedResource::make(
            [
                'message' => 'Tenant created.',
                'tenant' => $this->tenantService->create($request->validated()),
            ]
        );

        return $resource->response()->setStatusCode(Response::HTTP_CREATED);
    }
}
