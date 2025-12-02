<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;

    public function me(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return $this->error('Unauthorized', 401);
        }

        return $this->success(new UserResource($user), 'User info retrieved');
    }
}
