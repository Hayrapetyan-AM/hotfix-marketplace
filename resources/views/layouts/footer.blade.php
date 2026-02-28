<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <a href="{{ route('home') }}" class="text-lg font-bold bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">Marketplace</a>
            <div class="flex gap-6 text-sm text-gray-600 dark:text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Home</a>
                <a href="{{ route('projects.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Projects</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Dashboard</a>
                @endauth
            </div>
        </div>
        <p class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</footer>
