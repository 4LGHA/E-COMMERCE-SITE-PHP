<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Disputes') }}
            </h2>
            <a href="{{ route('vendor.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('vendor.disputes.create') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Type') }}</label>
                            <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="payout">{{ __('Payout') }}</option>
                                <option value="commission">{{ __('Commission') }}</option>
                                <option value="order">{{ __('Order') }}</option>
                                <option value="product">{{ __('Product') }}</option>
                                <option value="other">{{ __('Other') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Subject') }}</label>
                            <input type="text" name="subject" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-700">{{ __('Description') }}</label>
                            <textarea name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Order ID (optional)') }}</label>
                            <input type="number" name="order_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Earning ID (optional)') }}</label>
                            <input type="number" name="earning_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Disputed Amount (optional)') }}</label>
                            <input type="number" name="disputed_amount" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">{{ __('Attachments (optional)') }}</label>
                            <input type="file" name="attachments[]" multiple class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer focus:outline-none" />
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded" type="submit">{{ __('Submit Dispute') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Type') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Subject') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($disputes as $dispute)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ $dispute->created_at->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ ucfirst($dispute->type) }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ $dispute->subject }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($dispute->status === 'open') bg-yellow-100 text-yellow-800
                                                @elseif($dispute->status === 'resolved') bg-green-100 text-green-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($dispute->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">{{ __('No disputes found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $disputes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

