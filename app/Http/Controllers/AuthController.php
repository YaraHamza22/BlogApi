<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoginRequest;
use App\Http\Requests\StoreRegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /*Register a new user.
     */
    public function register(StoreRegisterRequest $request): \Illuminate\Http\JsonResponse
    {
        $user = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'Registration successful.',
            'user'    => new UserResource($user),
            'token'   => $user->createToken('auth_token')->plainTextToken,
        ], Response::HTTP_CREATED);
    }

    /* Authenticate and login the user.
     */
    public function login(StoreLoginRequest $request): \Illuminate\Http\JsonResponse
    {
        $credentials = $request->validated();
        $result = $this->authService->login($credentials);

        if (! $result['status']) {
            return response()->json([
                'message' => $result['message'],
            ], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'message' => 'Login successful.',
            'user'    => new UserResource($result['user']),
            'token'   => $result['token'],
        ], Response::HTTP_OK);
    }

    /*Logout current authenticated user.
     */
    public function logout(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ], Response::HTTP_OK);
    }

    /*Get current authenticated user.
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}

