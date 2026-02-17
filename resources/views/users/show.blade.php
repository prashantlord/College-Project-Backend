@extends('layouts.cms')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('dashboard.users.index') }}" class="inline-flex items-center text-primary hover:underline">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Users
    </a>

    <!-- Page Title -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">User Details</h1>
        <p class="text-gray-600 mt-1">View detailed information about this user</p>
    </div>

    <!-- User Info Card -->
    <x-cms.user-info-card :user="$user" />

    <!-- Stats Mini Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-cms.stat-card label="Number of Posts" :value="$postCount" />
        <x-cms.stat-card label="Images Uploaded" :value="$imageCount" />
    </div>

    <!-- User's Posts -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">User's Posts</h2>
        
        @if($user->posts->isEmpty())
            <p class="text-gray-500 text-center py-8">This user has not created any posts yet.</p>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach($user->posts as $post)
                    <x-cms.post-row :post="$post" :showDeleteButton="true" />
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
