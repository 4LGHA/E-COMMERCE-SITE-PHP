<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Role</label>
                            <select name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">All</option>
                                <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Admin</option>
                                <option value="vendor" {{ request('role')==='vendor' ? 'selected' : '' }}>Vendor</option>
                                <option value="logistics" {{ request('role')==='logistics' ? 'selected' : '' }}>Logistics</option>
                                <option value="finance" {{ request('role')==='finance' ? 'selected' : '' }}>Finance</option>
                                <option value="customer" {{ request('role')==='customer' ? 'selected' : '' }}>Customer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">All</option>
                                <option value="active" {{ request('status')==='active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status')==='inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        </div>
                        <div class="md:col-span-4 flex gap-2 justify-end">
                            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 rounded-md">Reset</a>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-md">Filter</button>
                        </div>
                    </form>

                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap">{{ $user->name }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap">{{ $user->email }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap capitalize">{{ $user->role ?? 'user' }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap">
                                            @if($user->status)
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Active</span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at?->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-right">
                                            <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $users->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

