<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class RegisterUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create($validated);
        $user->assignRole('user');
        $token = $user->createToken('Bearer-Token')->plainTextToken;

        return response()->json([
            'message' => 'Registered Successfully',
            'token' => $token,
            'user' => new UserResource($user),
        ]);

    }
}
