<x-admin-layout>
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white">← Back to orders</a>
        <h3 class="mt-2 text-lg font-semibold text-gray-900 dark:text-white">Order {{ $order->uuid }}</h3>
    </div>
    <div class="space-y-6 max-w-2xl">
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt><dd class="mt-1"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->status->value === 'completed' ? 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-700' }}">{{ $order->status->label() }}</span></dd></div>
                <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Amount</dt><dd class="mt-1 text-gray-900 dark:text-white">${{ number_format($order->amount, 2) }} {{ strtoupper($order->currency) }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">User</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $order->user->name }} ({{ $order->user->email }})</dd></div>
                <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Project</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $order->project->title }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $order->created_at->format('M j, Y H:i') }}</dd></div>
                @if($order->license)
                <div class="sm:col-span-2"><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">License key</dt><dd class="mt-1 font-mono text-sm text-gray-900 dark:text-white">{{ $order->license->license_key }}</dd></div>
                @endif
            </dl>
        </div>
    </div>
</x-admin-layout>
