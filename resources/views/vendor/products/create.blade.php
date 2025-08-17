<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Product') }}
            </h2>
            <a href="{{ route('vendor.products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                {{ __('Back to Products') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-6 rounded-md bg-red-50 p-4 border border-red-200">
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">{{ __('There were problems with your submission:') }}</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700">{{ __('Category') }}</label>
                                <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- {{ __('Select a category') }} --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Product Name') }}</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">{{ __('Price') }}</label>
                                <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Compare at price -->
                            <div>
                                <label for="compare_price" class="block text-sm font-medium text-gray-700">{{ __('Compare at Price (optional)') }}</label>
                                <input type="number" name="compare_price" id="compare_price" step="0.01" min="0" value="{{ old('compare_price') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- SKU -->
                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700">{{ __('SKU (optional)') }}</label>
                                <input type="text" name="sku" id="sku" value="{{ old('sku') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="PRD-XXXXXXXX">
                            </div>

                            <!-- Stock quantity -->
                            <div>
                                <label for="stock_quantity" class="block text-sm font-medium text-gray-700">{{ __('Stock Quantity') }}</label>
                                <input type="number" name="stock_quantity" id="stock_quantity" min="0" value="{{ old('stock_quantity', 0) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Track inventory -->
                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="track_inventory" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" @checked(old('track_inventory', true))>
                                    <span class="ml-2 text-sm text-gray-700">{{ __('Track inventory for this product') }}</span>
                                </label>
                            </div>

                            <!-- Weight -->
                            <div>
                                <label for="weight" class="block text-sm font-medium text-gray-700">{{ __('Weight (kg) (optional)') }}</label>
                                <input type="number" name="weight" id="weight" step="0.01" min="0" value="{{ old('weight') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Dimensions -->
                            <div>
                                <label for="dimensions" class="block text-sm font-medium text-gray-700">{{ __('Dimensions (optional)') }}</label>
                                <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions') }}" placeholder="L x W x H" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Featured -->
                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" @checked(old('is_featured', false))>
                                    <span class="ml-2 text-sm text-gray-700">{{ __('Mark as featured') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Short Description -->
                        <div>
                            <label for="short_description" class="block text-sm font-medium text-gray-700">{{ __('Short Description (optional)') }}</label>
                            <textarea name="short_description" id="short_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('short_description') }}</textarea>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
                            <textarea name="description" id="description" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('description') }}</textarea>
                        </div>

                        <!-- Images -->
                        <div>
                            <label for="images" class="block text-sm font-medium text-gray-700">{{ __('Images (up to 10)') }}</label>
                            <input type="file" name="images[]" id="images" accept="image/*" multiple class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer focus:outline-none">
                            <p class="mt-1 text-xs text-gray-500">{{ __('JPEG, JPG, PNG, GIF, or WebP up to 5MB each.') }}</p>
                        </div>

                        <!-- Attributes (optional, simple pairs) -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-medium text-gray-700">{{ __('Attributes (optional)') }}</label>
                                <button type="button" id="add-attr" class="text-sm text-blue-600 hover:text-blue-800">+ {{ __('Add attribute') }}</button>
                            </div>
                            <div id="attributes-wrapper" class="space-y-2">
                                <!-- Attribute rows will be appended here by a tiny inline script -->
                            </div>
                            <template id="attr-row-template">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                    <input type="text" name="attributes[][name]" placeholder="Name (e.g. Color)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <div class="flex gap-2">
                                        <input type="text" name="attributes[][value]" placeholder="Value (e.g. Red)" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <button type="button" class="remove-attr px-3 py-2 bg-red-50 text-red-700 rounded hover:bg-red-100">{{ __('Remove') }}</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('vendor.products.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded">{{ __('Cancel') }}</a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">{{ __('Create Product') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const addBtn = document.getElementById('add-attr');
            const wrap = document.getElementById('attributes-wrapper');
            const tpl = document.getElementById('attr-row-template');

            addBtn?.addEventListener('click', () => {
                const node = tpl.content.cloneNode(true);
                wrap.appendChild(node);
                attachRemoveHandlers();
            });

            function attachRemoveHandlers() {
                wrap.querySelectorAll('.remove-attr').forEach(btn => {
                    btn.onclick = () => btn.closest('.grid')?.remove();
                });
            }
        });
    </script>
</x-app-layout>

