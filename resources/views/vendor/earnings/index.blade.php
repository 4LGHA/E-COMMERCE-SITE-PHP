<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Earnings') }}
            </h2>
            <a href="{{ route('vendor.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500">{{ __('Total Earnings') }}</div>
                    <div class="text-2xl font-semibold">₱{{ number_format($summary['total_earnings'] ?? 0, 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500">{{ __('Pending') }}</div>
                    <div class="text-2xl font-semibold">₱{{ number_format($summary['pending_earnings'] ?? 0, 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500">{{ __('Paid Out') }}</div>
                    <div class="text-2xl font-semibold">₱{{ number_format($summary['paid_earnings'] ?? 0, 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500">{{ __('This Month') }}</div>
                    <div class="text-2xl font-semibold">₱{{ number_format($summary['this_month_earnings'] ?? 0, 2) }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('vendor.earnings.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Status') }}</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- {{ __('All') }} --</option>
                                <option value="pending" @selected(request('status')==='pending')>{{ __('Pending') }}</option>
                                <option value="paid_out" @selected(request('status')==='paid_out')>{{ __('Paid out') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Date from') }}</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Date to') }}</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div class="flex items-end gap-2">
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded" type="submit">{{ __('Filter') }}</button>
                            <a href="{{ route('vendor.earnings.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded">{{ __('Reset') }}</a>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Product') }}</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Gross') }}</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Commission') }}</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Net') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($earnings as $earning)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ $earning->earned_at?->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-blue-700">
                                            @if($earning->order)
                                                {{ $earning->order->order_number ?? ('#' . $earning->order->id) }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">
                                            {{ $earning->product?->name ?? '—' }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right text-gray-700">₱{{ number_format($earning->gross_amount, 2) }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right text-gray-700">₱{{ number_format($earning->commission_amount, 2) }} ({{ $earning->commission_rate * 100 }}%)</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right font-medium">₱{{ number_format($earning->net_amount, 2) }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($earning->status === 'paid_out') bg-green-100 text-green-800
                                                @elseif($earning->status === 'pending') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ str_replace('_', ' ', ucfirst($earning->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">{{ __('No earnings found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $earnings->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

