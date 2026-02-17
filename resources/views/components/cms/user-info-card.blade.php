@props(['user', 'showDeleteButton' => true])

<div class="bg-white rounded-lg shadow-md p-6 space-y-4">
    <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
        <!-- Avatar -->
        <x-cms.avatar :user="$user" size="large" />

        <!-- User Details -->
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-gray-600">{{ $user->email }}</p>
            <p class="text-sm text-gray-500 mt-2">
                Member since {{ $user->created_at->format('M d, Y') }}
            </p>
        </div>

        <!-- Delete Button -->
        @if($showDeleteButton)
            <form method="POST" action="{{ route('dashboard.users.destroy', $user->id) }}" 
                  onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"
                  class="w-full md:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full md:w-auto px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Delete User
                </button>
            </form>
        @endif
    </div>
</div>
