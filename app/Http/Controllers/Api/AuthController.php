<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\{LoginRequest, RegisterRequest};
use App\Services\AuthService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function register(RegisterRequest $req): JsonResponse
    {
        $result = $this->authService->registerUser($req->validated());
        return response()->json([
            'message' => 'User register SuccessFully',
            'data' => $result,
        ], Response::HTTP_CREATED);
    }
    public function login(LoginRequest $req): JsonResponse
    {
        $result = $this->authService->loginUser($req->validated());
        return response()->json([
            'message' => 'User Login SuccessFully',
            'data' => $result,
        ], Response::HTTP_OK);
    }

    public function logout(): JsonResponse
    {
        auth()->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'User Logout SuccessFully',
        ], Response::HTTP_OK);
    }
}
