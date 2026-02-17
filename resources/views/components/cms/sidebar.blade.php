@php
    $currentRoute = request()->route()->getName();
@endphp

<aside id="sidebar" class="fixed top-0 left-0 h-screen w-64 bg-white shadow-xl z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 sidebar-drawer closed md:open mt-16 md:mt-0">
    <div class="flex flex-col md:pt-6">
        <!-- Logo/Header (Desktop) -->
        <div class="hidden md:block px-6 py-4 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-primary">Living Heritage</h2>
            <p class="text-xs text-gray-600">Content Management</p>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'dashboard' ? 'bg-primary text-white' : 'text-gray-700 hover:bg-secondary' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('dashboard.users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ str_starts_with($currentRoute, 'dashboard.users') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-secondary' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="font-medium">Manage Users</span>
            </a>

            <a href="{{ route('dashboard.admins.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ str_starts_with($currentRoute, 'dashboard.admins') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-secondary' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span class="font-medium">Create Admin</span>
            </a>
        </nav>

        <!-- Logout Button -->
        <div class="px-4 py-4 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>

    </div>
</aside>
