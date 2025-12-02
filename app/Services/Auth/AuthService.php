<?php

namespace App\Services\Auth;

use App\Repositories\Auth\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(private AuthRepository $repo) {}

    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->repo->createUser($data);

        $token = JWTAuth::fromUser($user);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function login(array $data)
    {
        $token = auth()->guard('api')->attempt($data);
        if (! $token) {
            return null;
        }

        return [
            'token' => $token,
            'user' => auth('api')->user(),
        ];
    }

    public function logout()
    {
        $token = JWTAuth::getToken();

        if (!$token) {
            return false;
        }

        JWTAuth::invalidate($token);

        return true;
    }
}
