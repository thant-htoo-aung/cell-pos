<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{ $products->links() }}

            <div x-data="{ selectedProduct: null }" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-2 mb-2">
                @foreach($main_categories as $main_category)
                @php
                $categoryProducts = $products->where('main_category_id', $main_category->main_category_id);
                @endphp

                @if($categoryProducts->count() > 0)
                <div class="p-4 bg-gray-100 border-b border-gray-200">
                    <h3 class="font-semibold text-lg">{{ $main_category->main_category_name }}</h3>
                </div>

                @foreach($categoryProducts as $product)
                <div class="p-6 text-gray-900 flex justify-between items-center border-b border-gray-200">
                    <div class="w-50">
                        {{ $product->product_id }} - {{ $product->product_name }}
                    </div>
                    <div>
                        <a href="{{ route('product.edit', ['product_id' => $product->product_id]) }}">
                            <x-primary-button>{{ __('admin.edit') }}</x-primary-button>
                        </a>
                        <x-danger-button x-on:click.prevent="selectedProduct = {{ json_encode($product) }}; $dispatch('open-modal', 'confirm-product-deletion');">
                            {{ __('admin.delete') }}
                        </x-danger-button>
                    </div>
                </div>
                @endforeach
                @endif
                @endforeach

                @if($products->count() === 0)
                <div class="p-6 text-gray-500">
                    {{ __('admin.empty_product') }}
                </div>
                @endif

                <x-modal name="confirm-product-deletion" :show="$errors->productDeletion->isNotEmpty()" focusable>
                    <form method="post" x-bind:action="'{{ route('product.destroy', '') }}/' + selectedProduct?.product_id" class="p-6">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('admin.want_to_delete') }}
                            <span x-text="selectedProduct?.product_name"></span>?
                        </h2>

                        <div class="mt-6 flex justify-end">
                            <x-secondary-button x-on:click="$dispatch('close')">
                                {{ __('admin.cancel') }}
                            </x-secondary-button>

                            <x-danger-button class="ms-3">
                                {{ __('admin.delete_product') }}
                            </x-danger-button>
                        </div>
                    </form>
                </x-modal>
            </div>

            {{ $products->links() }}

        </div>
    </div>
</x-app-layout>