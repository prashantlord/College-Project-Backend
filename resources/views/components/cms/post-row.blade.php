@props(['post', 'showDeleteButton' => false])

<div class="bg-white rounded-lg shadow-sm p-4 hover:shadow-md transition-shadow">
    <div class="flex flex-col space-y-3">
        <!-- Author Info -->
        <div class="flex items-center gap-3">
            <x-cms.avatar :user="$post->user" size="small" />
            <span class="font-medium text-gray-900">{{ $post->user->name }}</span>
        </div>

        <!-- Message -->
        @if($post->message)
            <p class="text-gray-700">{{ Str::limit($post->message, 150) }}</p>
        @endif

        <!-- Post Meta -->
        <div class="flex flex-wrap items-center gap-4 text-sm">
            <!-- Image Indicator -->
            @if($post->post_image)
                <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-800 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    1
                </span>
            @endif

            <!-- Category -->
            @if($post->category)
                <span class="px-2 py-1 bg-secondary text-primary rounded font-medium">
                    {{ $post->category }}
                </span>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2 pt-2 border-t border-gray-200">
            <!-- View Button -->
            <a href="{{ route('dashboard.posts.show', $post->id) }}" 
               class="flex items-center gap-1 px-3 py-1.5 text-sm bg-primary text-white rounded hover:bg-opacity-90 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                View
            </a>

            <!-- Delete Button (Optional) -->
            @if($showDeleteButton)
                <form method="POST" action="{{ route('dashboard.posts.destroy', $post->id) }}" 
                      onsubmit="return confirm('Are you sure you want to delete this post?');"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-1 px-3 py-1.5 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
