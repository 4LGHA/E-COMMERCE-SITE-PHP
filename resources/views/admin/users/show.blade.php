<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Details') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-2">Basic Info</h3>
                            <p><span class="text-gray-500">Name:</span> {{ $user->name }}</p>
                            <p><span class="text-gray-500">Email:</span> {{ $user->email }}</p>
                            <p><span class="text-gray-500">Role:</span> {{ $user->role ?? 'user' }}</p>
                            <p><span class="text-gray-500">Status:</span> {{ $user->status ? 'Active' : 'Inactive' }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-2">Stats</h3>
                            @if(!empty($stats))
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($stats as $label => $value)
                                        <li><span class="text-gray-500">{{ ucwords(str_replace('_', ' ', $label)) }}:</span> {{ $value }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500">No role-specific stats.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">← Back to users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

