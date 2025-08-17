<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Finance Reports') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="space-y-4">
                        <p class="text-gray-600">{{ __('Choose a report to view.') }}</p>
                        <div class="flex gap-3">
                            <a href="{{ route('finance.reports.earnings') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md">{{ __('Earnings') }}</a>
                            <a href="{{ route('finance.reports.payouts') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md">{{ __('Payouts') }}</a>
                            <a href="{{ route('finance.reports.transactions') }}" class="px-4 py-2 bg-green-600 text-white rounded-md">{{ __('Transactions') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

