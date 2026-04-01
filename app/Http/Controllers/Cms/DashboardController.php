<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Factory|View
    {
        $userCount = User::query()->role('user')->count();
        $postCount = Post::query()->count();

        $recentPosts = Post::query()->orderBy('created_at', 'desc')
            ->with('user')
            ->limit(5)
            ->get();

        return view('dashboard', ['userCount' => $userCount, 'postCount' => $postCount, 'recentPosts' => $recentPosts]);
    }
}
