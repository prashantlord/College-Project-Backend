<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = \App\Models\User::query()
            ->role('user')
            ->when($request->search_users, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10, ['*'], 'users_page');

        $posts = \App\Models\Post::query()
            ->with('user')
            ->when($request->search_posts, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'posts_page');

        return view('dashboard', [
            'users' => $users,
            'posts' => $posts,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function destroyUser(\App\Models\User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function destroyPost(\App\Models\Post $post)
    {
        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }
}
