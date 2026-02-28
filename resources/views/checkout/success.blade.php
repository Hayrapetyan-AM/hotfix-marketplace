<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Payment successful') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-8 text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/40 flex items-center justify-center text-green-600 dark:text-green-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h1 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">Thank you for your purchase</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">You now have full access to <strong>{{ $order->project->title }}</strong>.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl font-semibold bg-violet-600 text-white hover:bg-violet-700 transition">Go to Dashboard</a>
                        <a href="{{ route('projects.show', $order->project->slug) }}" class="inline-flex items-center px-5 py-2.5 rounded-xl font-medium border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">View project</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
