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
    public function store(Request $request)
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
    public function update(ImageRequest $request): UserResource
    {
        if ($request->hasFile('profile_image')) {
            $profileImagePath = ImageUpload::upload($request->file('profile_image'), 'profile_images');
            $request->user()->profile_image_path = $profileImagePath;
        }
        if ($request->hasFile('banner_image')) {
            $bannerImagePath = ImageUpload::upload($request->file('banner_image'), 'banner_images');
            $request->user()->banner_image_path = $bannerImagePath;
        }
        $request->user()->save();

        return new UserResource($request->user());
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
