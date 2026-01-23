<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class GetUserController extends Controller
{
    public function index(Request $request): UserResource
    {
        $user = auth()->user();

        return new UserResource($user);
    }
}
