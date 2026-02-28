<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Projects</h3>
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 text-white font-medium hover:bg-violet-700 transition">Add project</a>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Title</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Category</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Sales</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($projects as $project)
                <tr>
                    <td class="px-5 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ $project->title }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $project->category->name }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">${{ number_format($project->price, 2) }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $project->orders_count }}</td>
                    <td class="px-5 py-3">
                        @if($project->is_active)
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200">Active</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">Inactive</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right text-sm">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="text-violet-600 dark:text-violet-400 hover:underline">Edit</a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="post" class="inline-block ms-2" onsubmit="return confirm('Delete this project?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $projects->links() }}
        </div>
    </div>
</x-admin-layout>
