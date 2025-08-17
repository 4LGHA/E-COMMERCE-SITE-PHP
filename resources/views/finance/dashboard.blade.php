<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Finance Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>{{ __('Welcome to the Finance Dashboard.') }}</p>
                    <div class="mt-4 space-x-3">
                        <a href="{{ route('finance.reports.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md">{{ __('Reports') }}</a>
                        <a href="{{ route('finance.payouts.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md">{{ __('Payouts') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

