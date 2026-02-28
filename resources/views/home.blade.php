<x-app-layout>
    {{-- Two-column hero: text left, image right --}}
    <section class="relative overflow-hidden bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="order-2 lg:order-1 animate-fade-in-up">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium bg-violet-100 dark:bg-violet-900/40 text-violet-700 dark:text-violet-300 mb-6">
                        <span class="w-2 h-2 rounded-full bg-violet-500 animate-pulse"></span>
                        Premium web projects
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        Ship faster with
                        <span class="bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">ready-made</span>
                        code
                    </h1>
                    <p class="mt-6 text-lg sm:text-xl text-gray-600 dark:text-gray-400 max-w-xl leading-relaxed">
                        Browse production-ready templates and full projects. Purchase a license, get instant access, and focus on what matters.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 text-base font-semibold rounded-xl bg-gray-900 dark:bg-white text-white dark:text-gray-900 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-200">
                            Browse projects
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3.5 text-base font-semibold rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-violet-500 hover:text-violet-600 dark:hover:text-violet-400 transition">
                            Create free account
                        </a>
                        @endguest
                    </div>
                    <div class="mt-12 flex flex-wrap gap-8 text-sm text-gray-500 dark:text-gray-400">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Instant download
                        </span>
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Secure payments
                        </span>
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Clean code
                        </span>
                    </div>
                </div>
                <div class="order-1 lg:order-2 relative animate-fade-in-up" style="animation-delay: 0.1s">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl shadow-gray-200/50 dark:shadow-black/30 ring-1 ring-gray-200/50 dark:ring-gray-700">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&q=80" alt="Dashboard and code" class="w-full h-auto aspect-[4/3] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 via-transparent to-transparent"></div>
                    </div>
                    <div class="absolute -z-10 -right-4 -bottom-4 w-full h-full rounded-2xl bg-gradient-to-br from-violet-500/20 to-fuchsia-500/20 blur-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why choose us: two columns with image left --}}
    <section class="py-20 sm:py-28 bg-white dark:bg-gray-900 border-y border-gray-200/50 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                <div class="relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl ring-1 ring-gray-200/50 dark:ring-gray-700">
                        <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1000&q=80" alt="Developer at work" class="w-full h-auto aspect-[4/3] object-cover">
                    </div>
                    <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-24 h-24 rounded-2xl bg-violet-500 flex items-center justify-center shadow-lg shadow-violet-500/30">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white">Why developers choose us</h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Professional quality, instant delivery, and licensing you can trust.</p>
                    <div class="mt-10 space-y-8">
                        <div class="flex gap-4">
                            <div class="shrink-0 w-12 h-12 rounded-xl bg-violet-100 dark:bg-violet-900/40 flex items-center justify-center text-violet-600 dark:text-violet-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Instant download</h3>
                                <p class="mt-1 text-gray-600 dark:text-gray-400">After payment, get immediate access to source files, assets, and documentation.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="shrink-0 w-12 h-12 rounded-xl bg-fuchsia-100 dark:bg-fuchsia-900/40 flex items-center justify-center text-fuchsia-600 dark:text-fuchsia-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Secure payments</h3>
                                <p class="mt-1 text-gray-600 dark:text-gray-400">Stripe-powered checkout. Your data is safe and every payment is verified.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="shrink-0 w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l4-4M2 20l4-16"/></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Clean, documented code</h3>
                                <p class="mt-1 text-gray-600 dark:text-gray-400">Well-structured projects ready to customize and extend. No lock-in.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($featured->isNotEmpty())
    <section class="py-20 sm:py-28 bg-gray-50 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-12">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white">Featured projects</h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Popular picks — ready to use in your next build</p>
                </div>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-violet-600 dark:text-violet-400 font-semibold hover:gap-3 transition-all">
                    View all
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featured as $project)
                <x-project-card :project="$project" class="group/card rounded-2xl overflow-hidden bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-violet-300 dark:hover:border-violet-600 hover:shadow-xl hover:shadow-violet-500/10 transition-all duration-300" />
                @endforeach
            </div>
            <div class="mt-10 text-center sm:hidden">
                <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-violet-600 dark:text-violet-400 font-semibold">View all projects</a>
            </div>
        </div>
    </section>
    @endif

    {{-- CTA: two columns with image --}}
    <section class="py-20 sm:py-28 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-violet-600 via-violet-700 to-fuchsia-700 dark:from-violet-800 dark:to-fuchsia-900 p-8 sm:p-12 lg:p-16">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
                <div class="relative grid lg:grid-cols-2 gap-12 items-center">
                    <div class="text-white">
                        <h2 class="text-3xl sm:text-4xl font-bold">Ready to build something great?</h2>
                        <p class="mt-4 text-lg text-white/90">Join developers who ship faster with production-ready templates.</p>
                        <div class="mt-8">
                            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 text-base font-semibold rounded-xl bg-white text-violet-600 shadow-xl hover:bg-gray-100 transition">
                                Browse all projects
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&q=80" alt="Laptop and code" class="rounded-2xl shadow-2xl w-full max-w-md ml-auto aspect-video object-cover ring-4 ring-white/20">
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
