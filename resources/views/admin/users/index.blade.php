<x-admin-layout>
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Users</h3>
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Role</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Orders</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($users as $user)
                <tr>
                    <td class="px-5 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $user->email }}</td>
                    <td class="px-5 py-3 text-sm"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $user->role->value === 'admin' ? 'bg-violet-100 dark:bg-violet-900/40 text-violet-800 dark:text-violet-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">{{ $user->role->label() }}</span></td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $user->orders_count }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $user->created_at->format('M j, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700">{{ $users->links() }}</div>
    </div>
</x-admin-layout>
