<header class="bg-white shadow-md fixed top-0 left-0 right-0 z-40 md:pl-64">
    <div class="flex items-center justify-between px-4 py-4">
        <!-- Hamburger Menu (Mobile Only) -->
        <button id="hamburger-btn" class="md:hidden text-gray-600 hover:text-primary focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path class="hamburger-line" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- CMS Logo/Title -->
    <div class="flex items-center">
            <h1 class="text-xl md:text-2xl font-bold text-primary"> Admin Panel</h1>
        </div>

        <!-- User Info -->
        <div class="flex items-center gap-3">
            <x-cms.avatar :user="auth()->user()" size="small" />
            <span class="hidden sm:inline text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
        </div>
    </div>
</header>
