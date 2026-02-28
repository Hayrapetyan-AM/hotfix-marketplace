@props(['project', 'showCategory' => true, 'aspect' => 'video'])
@php
    $imgSrc = $project->thumbnail_path
        ? asset('storage/' . $project->thumbnail_path)
        : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&q=80';
    $aspectClass = $aspect === 'square' ? 'aspect-square' : 'aspect-video';
@endphp
<a href="{{ route('projects.show', $project->slug) }}" {{ $attributes->merge(['class' => 'group rounded-2xl overflow-hidden bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-violet-300 dark:hover:border-violet-600 hover:shadow-xl hover:shadow-violet-500/10 transition-all duration-300']) }}>
    <div class="{{ $aspectClass }} bg-gray-100 dark:bg-gray-700 relative overflow-hidden">
        <img src="{{ $imgSrc }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @if($project->is_featured)
            <span class="absolute top-3 left-3 px-2.5 py-1 text-xs font-semibold rounded-lg bg-violet-600 text-white shadow">Featured</span>
        @endif
    </div>
    <div class="p-4 sm:p-5">
        @if($showCategory)
            <p class="text-sm font-medium text-violet-600 dark:text-violet-400">{{ $project->category->name }}</p>
        @endif
        <h2 class="mt-1 font-bold text-gray-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-400 transition line-clamp-2">{{ $project->title }}</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $project->short_description }}</p>
        <p class="mt-3 text-lg font-bold text-violet-600 dark:text-violet-400">${{ number_format($project->price, 2) }}</p>
    </div>
</a>
