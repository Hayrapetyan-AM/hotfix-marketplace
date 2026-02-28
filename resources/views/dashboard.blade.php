<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My purchases') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($licenses->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 overflow-hidden">
                    <div class="p-10 sm:p-16 text-center">
                        <div class="mx-auto w-20 h-20 rounded-2xl bg-violet-100 dark:bg-violet-900/40 flex items-center justify-center text-violet-600 dark:text-violet-400">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">No purchases yet</h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-400 max-w-sm mx-auto">When you buy a project, it will appear here with a download link and license key.</p>
                        <a href="{{ route('projects.index') }}" class="mt-8 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold bg-violet-600 text-white hover:bg-violet-700 transition shadow-lg shadow-violet-500/25">Browse projects</a>
                    </div>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($licenses as $license)
                        @php
                            $imgSrc = $license->project->thumbnail_path
                                ? asset('storage/' . $license->project->thumbnail_path)
                                : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&q=80';
                        @endphp
                        <div class="rounded-2xl overflow-hidden bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-lg transition flex flex-col">
                            <div class="aspect-video bg-gray-100 dark:bg-gray-700">
                                <img src="{{ $imgSrc }}" alt="{{ $license->project->title }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <p class="text-sm font-medium text-violet-600 dark:text-violet-400">{{ $license->project->category->name }}</p>
                                <h3 class="mt-1 font-bold text-gray-900 dark:text-white">{{ $license->project->title }}</h3>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-2 flex-1">{{ $license->project->short_description }}</p>
                                <p class="mt-3 text-xs font-mono text-gray-500 dark:text-gray-400">License: {{ $license->license_key }}</p>
                            </div>
                            <div class="p-5 pt-0 flex gap-3">
                                <a href="{{ route('projects.show', $license->project->slug) }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">View</a>
                                @if($license->project->download_path)
                                    <a href="{{ route('dashboard.download', $license->id) }}" class="flex-1 text-center px-4 py-2.5 text-sm font-semibold rounded-xl bg-violet-600 text-white hover:bg-violet-700 transition">Download</a>
                                @else
                                    <span class="flex-1 text-center px-4 py-2.5 text-sm text-gray-400 cursor-not-allowed rounded-xl bg-gray-100 dark:bg-gray-700" title="Download not available">Download</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
