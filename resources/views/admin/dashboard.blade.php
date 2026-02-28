<x-admin-layout>
    <div class="space-y-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Projects</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['projects'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Orders</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['orders'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revenue</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">${{ number_format($stats['revenue'], 2) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Users</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['users'] }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-gray-900 dark:text-white">Recent orders</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Order</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">User</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Project</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="px-5 py-3 text-sm text-gray-900 dark:text-white"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ Str::limit($order->uuid, 8) }}</a></td>
                            <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $order->user->email }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $order->project->title }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">${{ number_format($order->amount, 2) }}</td>
                            <td class="px-5 py-3"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->status->value === 'completed' ? 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">{{ $order->status->label() }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
