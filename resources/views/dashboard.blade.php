@extends('layouts.cms')

@section('content')
<div class="space-y-6">
    <!-- Page Title -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome to the Living Heritage CMS</p>
    </div>

    <!-- Platform Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-cms.stat-card label="Total Users" :value="$userCount" />
        <x-cms.stat-card label="Total Posts" :value="$postCount" />
    </div>

    <!-- Recent Posts -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">5 Recent Posts</h2>

        @if($recentPosts->isEmpty())
            <p class="text-gray-500 text-center py-8">No posts found.</p>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach($recentPosts as $post)
                    <x-cms.post-row :post="$post" />
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
