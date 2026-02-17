@extends('layouts.cms')

@section('content')
    <div class="space-y-6">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="inline-flex items-center text-primary hover:underline">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back
        </a>

        <!-- Page Title -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Post Details</h1>
            <p class="text-gray-600 mt-1">View detailed information about this post</p>
        </div>

        <!-- User Info Section -->
        <x-cms.user-info-card :user="$post->user" :showDeleteButton="true"/>

        <!-- Post Details -->
        <div class="bg-white rounded-lg shadow-md p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Post Content</h2>
                <form method="POST" action="{{ route('dashboard.posts.destroy', $post->id) }}"
                      onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        Delete Post
                    </button>
                </form>
            </div>

            <div class="space-y-4">
                <!-- Category -->
                @if($post->category)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <span class="inline-block px-4 py-2 bg-secondary text-primary rounded-lg font-medium">
                        {{ $post->category }}
                    </span>
                    </div>
                @endif

                <!-- Message -->
                @if($post->message)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <div class="p-4 bg-gray-50 rounded-lg text-gray-700">
                            {{ $post->message }}
                        </div>
                    </div>
                @endif

                <!-- Image -->
                @if($post->post_image)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                        <div class="mt-2">
                            <img src="{{ $post->post_image }}"
                                 alt="Post image"
                                 class="max-w-full h-auto rounded-lg shadow-md">
                        </div>
                    </div>
                @endif

                <!-- Post Metadata -->
                <div class="pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        Posted on {{ $post->created_at->format('F j, Y \a\t g:i A') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
