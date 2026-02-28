<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Categories</h3>
        <form action="{{ route('admin.categories.store') }}" method="post" class="flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="New category name" required class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-violet-500 focus:ring-violet-500 text-sm">
            <button type="submit" class="px-4 py-2 rounded-lg bg-violet-600 text-white text-sm font-medium hover:bg-violet-700 transition">Add</button>
        </form>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Projects</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Active</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($categories as $category)
                <tr>
                    <td class="px-5 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ $category->name }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $category->slug }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $category->projects_count }}</td>
                    <td class="px-5 py-3">@if($category->is_active)<span class="text-green-600 dark:text-green-400">Yes</span>@else<span class="text-gray-500">No</span>@endif</td>
                    <td class="px-5 py-3 text-right text-sm">
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="post" class="inline-block" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700">{{ $categories->links() }}</div>
    </div>
</x-admin-layout>
