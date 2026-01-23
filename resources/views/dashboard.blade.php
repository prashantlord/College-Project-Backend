<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Users Management -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Users Management</h3>
                    
                    <!-- Search User -->
                    <form method="GET" action="{{ route('dashboard') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search_users" value="{{ request('search_users') }}" placeholder="Search by name or email" class="border p-2 rounded w-full md:w-1/3">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
                    </form>

                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 border-b text-left">Name</th>
                                    <th class="py-2 px-4 border-b text-left">Email</th>
                                    <th class="py-2 px-4 border-b text-left">Created At</th>
                                    <th class="py-2 px-4 border-b text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-2 px-4 border-b">{{ $user->name }}</td>
                                    <td class="py-2 px-4 border-b">{{ $user->email }}</td>
                                    <td class="py-2 px-4 border-b">{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td class="py-2 px-4 border-b text-right">
                                        <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $users->appends(['search_posts' => request('search_posts')])->links() }}
                    </div>
                </div>
            </div>

            <!-- Posts Management -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Posts Management</h3>
                    
                    <!-- Search Post -->
                    <form method="GET" action="{{ route('dashboard') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search_posts" value="{{ request('search_posts') }}" placeholder="Search by author name" class="border p-2 rounded w-full md:w-1/3">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
                    </form>

                    <!-- Posts Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 border-b text-left">Author</th>
                                    <th class="py-2 px-4 border-b text-left">Message</th>
                                    <th class="py-2 px-4 border-b text-left">Created At</th>
                                    <th class="py-2 px-4 border-b text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-2 px-4 border-b">{{ $post->user->name }}</td>
                                    <td class="py-2 px-4 border-b">{{ Str::limit($post->message, 50) }}</td>
                                    <td class="py-2 px-4 border-b">{{ $post->created_at->format('Y-m-d') }}</td>
                                    <td class="py-2 px-4 border-b text-right">
                                        <form method="POST" action="{{ route('dashboard.posts.destroy', $post) }}" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $posts->appends(['search_users' => request('search_users')])->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
