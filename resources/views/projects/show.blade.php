<x-app-layout>
    @push('meta')
        <meta property="og:title" content="{{ $project->title }}">
        <meta property="og:description" content="{{ $project->short_description }}">
        <meta property="og:type" content="website">
        @if($project->thumbnail_path)
        <meta property="og:image" content="{{ asset('storage/' . $project->thumbnail_path) }}">
        @endif
    @endpush

    <article class="pb-16">
        {{-- Hero: two columns (title + meta left, image/preview right) --}}
        <div class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
                <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-start">
                    <div>
                        <p class="text-sm font-semibold text-violet-600 dark:text-violet-400">{{ $project->category->name }}</p>
                        <h1 class="mt-2 text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white tracking-tight">{{ $project->title }}</h1>
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">{{ $project->short_description }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            <p class="text-2xl sm:text-3xl font-bold text-violet-600 dark:text-violet-400">${{ number_format($project->price, 2) }}</p>
                            <span class="text-sm text-gray-500 dark:text-gray-400">One-time · Regular license</span>
                        </div>
                        @auth
                            @if(auth()->user()->hasPurchased($project))
                                <p class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 text-sm font-medium">You own this project</p>
                                <a href="{{ route('dashboard') }}" class="mt-4 inline-flex px-5 py-2.5 rounded-xl font-semibold bg-violet-600 text-white hover:bg-violet-700 transition">Go to Dashboard</a>
                            @else
                                <form action="{{ route('checkout.redirect') }}" method="post" class="mt-6">
                                    @csrf
                                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-lg shadow-violet-500/25 hover:opacity-90 transition">
                                        Purchase — ${{ number_format($project->price, 2) }}
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white hover:opacity-90 transition">Log in to purchase</a>
                        @endauth
                        <ul class="mt-8 flex flex-wrap gap-6 text-sm text-gray-500 dark:text-gray-400">
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Instant download</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Secure payment</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Version {{ $project->version }}</li>
                        </ul>
                    </div>
                    <div class="relative">
                        @if($project->preview_url)
                            <div class="rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl ring-1 ring-gray-200/50 dark:ring-gray-700">
                                <div class="aspect-video">
                                    <iframe src="{{ $project->preview_url }}" class="w-full h-full min-h-[280px]" title="Live preview of {{ $project->title }}"></iframe>
                                </div>
                                <p class="p-3 text-sm text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">Live preview</p>
                            </div>
                        @elseif($project->thumbnail_path)
                            <div class="rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-xl ring-1 ring-gray-200/50 dark:ring-gray-700">
                                <img src="{{ asset('storage/' . $project->thumbnail_path) }}" alt="{{ $project->title }}" class="w-full h-auto aspect-video object-cover">
                            </div>
                        @else
                            <div class="rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-xl ring-1 ring-gray-200/50 dark:ring-gray-700">
                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1000&q=80" alt="{{ $project->title }}" class="w-full h-auto aspect-video object-cover">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="max-w-3xl space-y-12">
                    @if($project->screenshots->isNotEmpty())
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Screenshots</h2>
                        <div class="grid sm:grid-cols-2 gap-4">
                            @foreach($project->screenshots as $shot)
                                <div class="rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm">
                                    <img src="{{ asset('storage/' . $shot->path) }}" alt="{{ $shot->alt ?? $project->title }}" class="w-full h-auto">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="prose dark:prose-invert max-w-none">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Description</h2>
                        <div class="mt-4 text-gray-600 dark:text-gray-400">{!! nl2br(e($project->description)) !!}</div>
                    </div>

                    @if($project->key_features && count($project->key_features) > 0)
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Key features</h2>
                        <ul class="grid sm:grid-cols-2 gap-2">
                            @foreach($project->key_features as $feature)
                                <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($project->tech_stack && count($project->tech_stack) > 0)
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Tech stack</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->tech_stack as $tech)
                                <span class="px-3 py-1 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($project->demo_video_url)
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Demo video</h2>
                        <div class="aspect-video rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-900">
                            <iframe src="{{ $project->demo_video_url }}" class="w-full h-full" allowfullscreen title="Demo video"></iframe>
                        </div>
                    </div>
                    @endif

                    @if($project->faqs->isNotEmpty())
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
                        <dl class="space-y-4">
                            @foreach($project->faqs as $faq)
                                <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                                    <dt class="font-medium text-gray-900 dark:text-white">{{ $faq->question }}</dt>
                                    <dd class="mt-2 text-gray-600 dark:text-gray-400">{{ $faq->answer }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                    @endif

                    @if($project->testimonials->isNotEmpty())
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Testimonials</h2>
                        <div class="space-y-4">
                            @foreach($project->testimonials as $t)
                                <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-5 bg-gray-50 dark:bg-gray-800/50">
                                    <p class="text-gray-600 dark:text-gray-400">"{{ $t->content }}"</p>
                                    <p class="mt-3 font-medium text-gray-900 dark:text-white">{{ $t->author_name }}</p>
                                    @if($t->author_role)<p class="text-sm text-gray-500 dark:text-gray-400">{{ $t->author_role }}</p>@endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

            @if($related->isNotEmpty())
            <section class="mt-20 pt-14 border-t border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Related projects</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($related as $r)
                        <x-project-card :project="$r" />
                    @endforeach
                </div>
            </section>
            @endif
        </div>
    </article>
</x-app-layout>
