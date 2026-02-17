<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): UserResource
    {
        $user = Auth::user();

        return new UserResource($user);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): UserResource
    {
        $user = User::query()->findOrFail($id);

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ImageRequest $request, int $user): UserResource
    {
        $auth_user = $request->user();

        if ($user !== $auth_user->id) {
            abort(403, 'Unauthorized');
        }

        if ($request->hasFile('profile_image')) {
            if ($auth_user->profile_image_path) {
                ImageUpload::delete($auth_user->profile_image_path);
            }

            $profileImagePath = ImageUpload::upload('profile_images', $request->file('profile_image'));
            $auth_user->profile_image_path = $profileImagePath;
        }

        if ($request->hasFile('banner_image')) {
            if ($auth_user->banner_image_path) {
                ImageUpload::delete($auth_user->banner_image_path);
            }

            $bannerImagePath = ImageUpload::upload('banner_images', $request->file('banner_image'));
            $auth_user->banner_image_path = $bannerImagePath;
        }

        $auth_user->save();

        return new UserResource($auth_user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): Response
    {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
