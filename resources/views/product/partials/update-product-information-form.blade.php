<section">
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
                @foreach($main_categories as $main_category)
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
            <x-input-label for="product_type" :value="__('Select Type')" />
            <x-select-input id="product_type" name="product_type">
                <option value="0" {{ $product->product_type  == 0 ? 'selected' : '' }}>{{ __('Phone Type') }}</option>
                <option value="1" {{ $product->product_type  == 1 ? 'selected' : '' }}>{{ __('Accessories Type') }}</option>
                <option value="2" {{ $product->product_type  == 2 ? 'selected' : '' }}>{{ __('Other Type') }}</option>
            </x-select-input>
        </div>

        <div>
            <x-input-label for="product_name" :value="__('Product Name')" />
            <x-text-input id="product_name" name="product_name" type="text" class="mt-1 block w-full" :value="old('product_name', $product->product_name)" required autofocus autocomplete="product_name" placeholder="Enter product" />
            <x-input-error class="mt-2" :messages="$errors->get('product_name')" />
        </div>

        <div id="product_code_div">
            <x-input-label for="product_code" :value="__('Product Code')" />
            <x-text-input id="product_code" name="product_code" type="text" class="mt-1 block w-full" :value="old('product_code', $product->product_code)" required autocomplete="off" placeholder="Scan barcode or enter manually" />
            <x-input-error class="mt-2" :messages="$errors->get('product_code')" />
        </div>

        <div id="product_brand_div">
            <x-input-label for="product_brand" :value="__('Brand')" />
            <x-text-input id="product_brand" name="product_brand" type="text" class="mt-1 block w-full" :value="old('product_brand', $product->product_brand)"  required autofocus autocomplete="product_brand" placeholder="Enter brand" />
            <x-input-error class="mt-2" :messages="$errors->get('product_brand')" />
        </div>

        <div id="product_model_div">
            <x-input-label for="product_model" :value="__('Model')" />
            <x-text-input id="product_model" name="product_model" type="text" class="mt-1 block w-full" :value="old('product_model', $product->product_model)"  required autofocus autocomplete="product_model" placeholder="Enter model" />
            <x-input-error class="mt-2" :messages="$errors->get('product_model')" />
        </div>

        <div id="product_color_div">
            <x-input-label for="product_color" :value="__('Color')" />
            <x-text-input id="product_color" name="product_color" type="text" class="mt-1 block w-full" :value="old('product_color', $product->product_color)"  required autofocus autocomplete="product_color" placeholder="Enter color" />
            <x-input-error class="mt-2" :messages="$errors->get('product_color')" />
        </div>

        <div id="product_ram_div">
            <x-input-label for="product_ram" :value="__('Select Ram')" />
            <x-select-input id="product_ram" name="product_ram">
                @foreach ($rams as $ram)
                <option value="{{ $ram }}" {{ $product->product_ram  == $ram ? 'selected' : '' }}>{{ $ram }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div id="product_rom_div">
            <x-input-label for="product_rom" :value="__('Select Rom')" />
            <x-select-input id="product_rom" name="product_rom">
                @foreach ($roms as $rom)
                <option value="{{ $rom }}" {{ $product->product_rom  == $rom ? 'selected' : '' }}>{{ $rom }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div id="currency_type_div">
            <x-input-label for="currency_type" :value="__('Select Currency Type')" />
            <x-select-input id="currency_type" name="currency_type" x-model="currency_type">
                <option value="0" {{ $product->currency_type  == 0 ? 'selected' : '' }}>{{ __('THB') }}</option>
                <option value="1" {{ $product->currency_type  == 1 ? 'selected' : '' }}>{{ __('MMK') }}</option>
            </x-select-input>
        </div>

        <div id="product_cost_div">
            <x-input-label for="product_cost" :value="__('Cost')" />
            <x-text-input id="product_cost" name="product_cost" type="number" class="mt-1 block w-full" :value="old('product_cost', $product->product_cost)"  required autofocus autocomplete="product_cost" placeholder="Enter cost" />
            <x-input-error class="mt-2" :messages="$errors->get('product_cost')" />
        </div>

        <div id="product_price_div">
            <x-input-label for="product_price" :value="__('Sell Price')" />
            <x-text-input id="product_price" name="product_price" type="number" class="mt-1 block w-full" :value="old('product_price', $product->product_price)"  required autofocus autocomplete="product_price" placeholder="Enter price" />
            <x-input-error class="mt-2" :messages="$errors->get('product_price')" />
        </div>

        <div id="product_qty_div">
            <x-input-label for="product_qty" :value="__('Quantity')" />
            <x-text-input id="product_qty" name="product_qty" type="number" class="mt-1 block w-full" :value="old('product_qty', $product->product_qty)"  required autofocus autocomplete="product_qty" placeholder="Enter quality" />
            <x-input-error class="mt-2" :messages="$errors->get('product_qty')" />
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
<script>
    $(document).ready(function() {
        // Barcode scanner functionality
        let lastScanTime = 0;
        let scanData = '';

        $('#product_code').on('keypress', function(e) {
            const currentTime = new Date().getTime();

            // If time between keypresses is short (less than 50ms), assume it's a scanner
            if (currentTime - lastScanTime < 50) {
                scanData += String.fromCharCode(e.which);
            } else {
                scanData = String.fromCharCode(e.which);
            }

            lastScanTime = currentTime;
        });

        $('#product_code').on('keydown', function(e) {
            // When Enter key is pressed (scanners typically send an Enter after the barcode)
            if (e.which === 13) {
                e.preventDefault();

                // Only process if we have scan data (to distinguish from manual Enter press)
                if (scanData.length > 0) {
                    $(this).val(scanData.trim());
                    scanData = '';

                    // Optionally move focus to next field
                    $('#product_name').focus();
                }
            }
        });

        function togglePhoneFields() {
            var productType = $("#product_type").val();
            if (productType == "0") {
                $("#product_brand_div, #product_model_div, #product_color_div, #product_ram_div, #product_rom_div").show();
                $("#product_qty_div").hide();

                $("#product_brand, #product_model, #product_color, #product_ram, #product_rom").attr("required", true);
                $("#product_qty").removeAttr("required");

            } else {
                $("#product_brand_div, #product_model_div, #product_color_div, #product_ram_div, #product_rom_div").hide();
                $("#product_qty_div").show();

                $("#product_brand, #product_model, #product_color, #product_ram, #product_rom").removeAttr("required");
                $("#product_qty").attr("required", true);
            }
        }

        togglePhoneFields();
        $("#product_type").change(togglePhoneFields);

        $('#main_category_id').on('change', function () {
            var mainCategoryId = $(this).val();
            var url = "{{ route('product.get-subcategories', ['main_category_id' => '__ID__']) }}".replace('__ID__', mainCategoryId);

            if (mainCategoryId) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (data) {
                        $('#sub_category_id').empty().append('<option value="">------</option>');
                        $.each(data, function (key, value) {
                            $('#sub_category_id').append('<option value="' + value.sub_category_id + '" >' + value.sub_category_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_category_id').empty().append('<option value="">------</option>');
            }
        });
    });
</script>