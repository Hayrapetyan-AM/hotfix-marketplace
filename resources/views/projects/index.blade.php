<x-app-layout>
    {{-- Page hero: two columns --}}
    <section class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200/50 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white tracking-tight">
                        Explore
                        <span class="bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">projects</span>
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-xl">
                        Production-ready templates and full projects. Filter by category, stack, or price and find the right fit.
                    </p>
                </div>
                <div class="relative hidden lg:block">
                    <div class="rounded-2xl overflow-hidden shadow-xl ring-1 ring-gray-200/50 dark:ring-gray-700">
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80" alt="Projects" class="w-full h-auto aspect-video object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filters --}}
            <form action="{{ route('projects.index') }}" method="get" class="flex flex-wrap gap-4 items-end p-4 rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm mb-10">
                <div class="w-full sm:w-56">
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search projects..." class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-violet-500 focus:ring-violet-500 text-sm">
                </div>
                <div class="w-full sm:w-44">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                    <select name="category_id" id="category_id" class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-violet-500 focus:ring-violet-500 text-sm">
                        <option value="">All categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-40">
                    <label for="sort" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sort by</label>
                    <select name="sort" id="sort" class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-violet-500 focus:ring-violet-500 text-sm">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High</option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Popular</option>
                        <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured</option>
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-sm font-semibold hover:opacity-90 transition">
                    Apply
                </button>
            </form>

            {{-- Grid --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
                @forelse($projects as $project)
                    <x-project-card :project="$project" />
                @empty
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 py-20 text-center">
                        <svg class="mx-auto h-14 w-14 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <p class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No projects match your filters</p>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Try adjusting search or category</p>
                        <a href="{{ route('projects.index') }}" class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-violet-600 dark:text-violet-400 font-semibold hover:bg-violet-50 dark:hover:bg-violet-900/20 transition">Clear filters</a>
                    </div>
                @endforelse
            </div>

            @if($projects->hasPages())
                <div class="mt-14">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
