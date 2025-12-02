<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\TokenResource;
use App\Http\Resources\User\UserResource;
use App\Services\Auth\AuthService;
use App\Traits\ApiResponse;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private AuthService $service) {}

    public function register(RegisterRequest $request)
    {
        $result = $this->service->register($request->validated());
        return $this->success([
            'user' => new UserResource($result['user']),
            'token' => new TokenResource($result['token'])
        ], 'You are registered');
    }

    public function login(LoginRequest $request)
    {
        $result = $this->service->login($request->validated());

        if (! $result) {
            return $this->error('Invalid info', 401);
        }

        return $this->success([
            'user' => new UserResource($result['user']),
            'token' => new TokenResource($result['token'])
        ], 'You are logged in');
    }

    public function logout()
    {
        $this->service->logout();
        return $this->success(null, 'Logged out');
    }
}
