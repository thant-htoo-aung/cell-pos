<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Product Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your product information.") }}
        </p>
    </header>

    <form method="post" action="{{ route('product.update', ['product_id' => $product->product_id]) }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="main_category_id" :value="__('Select Main Category')" />
            <x-select-input id="main_category_id" name="main_category_id">
                <option value="" selected>------</option>
                @foreach($product_categories as $main_category)
                    <option value="{{ $main_category->main_category_id }}" {{ $product->main_category_id  == $main_category->main_category_id ? 'selected' : '' }}>{{ $main_category->main_category_name }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div>
            <x-input-label for="sub_category_id" :value="__('Select Sub Category')" />
            <x-select-input id="sub_category_id" name="sub_category_id">
                <option value="" selected>------</option>
                @foreach($sub_categories as $sub_category)
                    <option value="{{ $sub_category->sub_category_id }}" {{ $product->sub_category_id  == $sub_category->sub_category_id ? 'selected' : '' }}>{{ $sub_category->sub_category_name }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div>
            <x-input-label for="product_name" :value="__('Product Name')" />
            <x-text-input id="product_name" name="product_name" type="text" class="mt-1 block w-full" :value="old('product_name', $product->product_name)" required autofocus autocomplete="product_name" placeholder="Enter product" />
            <x-input-error class="mt-2" :messages="$errors->get('product_name')" />
        </div>

        <div>
            <x-input-label for="product_code" :value="__('Product Code')" />
            <x-text-input id="product_code" name="product_code" type="text" class="mt-1 block w-full" :value="old('product_code', $product->product_code)"  required autofocus autocomplete="product_code" placeholder="Enter code" />
            <x-input-error class="mt-2" :messages="$errors->get('product_code')" />
        </div>

        <div>
            <x-input-label for="product_price" :value="__('Product Price')" />
            <x-text-input id="product_price" name="product_price" type="text" class="mt-1 block w-full" :value="old('product_price', $product->product_price)"  required autofocus autocomplete="product_price" placeholder="Enter price" />
            <x-input-error class="mt-2" :messages="$errors->get('product_price')" />
        </div>

        <div>
            <x-input-label for="product_qty" :value="__('Quantity')" />
            <x-select-input id="product_qty" name="product_qty">
                @for ($i = 0; $i <= 9; $i++)
                <option value="{{ $i }}" {{ $product->product_qty  == $i ? 'selected' : $i }}>{{ $i }}</option>
                @endfor
            </x-select-input>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-redirect-button :route="route('product')">{{ __('Back') }}</x-redirect-button>

            @if (session('status') === 'product-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>