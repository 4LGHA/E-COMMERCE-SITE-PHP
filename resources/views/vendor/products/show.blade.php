<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            <a href="{{ route('vendor.products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                {{ __('Back to Products') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            @if($product->main_image)
                                <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="w-full rounded-lg object-cover">
                            @endif
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
                                <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($product->status === 'approved') bg-green-100 text-green-800
                                    @elseif($product->status === 'pending_approval') bg-yellow-100 text-yellow-800
                                    @elseif($product->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $product->status)) }}
                                </span>
                            </div>
                            <p class="text-gray-600">{{ $product->short_description }}</p>
                            <p class="text-2xl font-semibold">₱{{ number_format($product->price, 2) }}</p>
                            @if($product->compare_price)
                                <p class="text-sm text-gray-500 line-through">₱{{ number_format($product->compare_price, 2) }}</p>
                            @endif
                            <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
                            <p class="text-sm text-gray-500">Category: {{ $product->category?->name }}</p>
                            <p class="text-sm text-gray-500">Stock: {{ $product->track_inventory ? $product->stock_quantity : 'Not tracked' }}</p>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-2">{{ __('Description') }}</h4>
                        <div class="prose max-w-none">{!! nl2br(e($product->description)) !!}</div>
                    </div>

                    @if(!empty($product->attributes))
                        <div>
                            <h4 class="text-lg font-semibold mb-2">{{ __('Attributes') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach($product->attributes as $attr)
                                    <div class="rounded border p-3">
                                        <div class="text-sm text-gray-500">{{ $attr['name'] }}</div>
                                        <div class="font-medium">{{ $attr['value'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-3">
                        @if(in_array($product->status, ['draft', 'rejected']))
                            <form action="{{ route('vendor.products.submit', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">{{ __('Submit for Approval') }}</button>
                            </form>
                        @endif
                        @if($product->status !== 'approved')
                            <a href="{{ route('vendor.products.edit', $product) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">{{ __('Edit') }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

