<x-admin-layout>
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Orders</h3>
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Date</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Order</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">User</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Project</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($orders as $order)
                <tr>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $order->created_at->format('M j, Y') }}</td>
                    <td class="px-5 py-3 text-sm font-mono text-gray-900 dark:text-white">{{ Str::limit($order->uuid, 8) }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $order->user->email }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $order->project->title }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">${{ number_format($order->amount, 2) }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->status->value === 'completed' ? 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">{{ $order->status->label() }}</span></td>
                    <td class="px-5 py-3 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-violet-600 dark:text-violet-400 hover:underline text-sm">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700">{{ $orders->links() }}</div>
    </div>
</x-admin-layout>
