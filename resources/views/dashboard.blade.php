<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('admin.dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="cartHandler()" x-init="init()">
            <div class="flex">
                <!-- Left Section (Product Table) -->
                <div class="w-3/5 pr-4">
                    <form method="GET" action="{{ route('dashboard') }}" id="searchForm" class="mb-6 p-4 bg-white shadow-sm sm:rounded-lg">
                        <h3 class="text-lg font-bold mb-4">{{ __('admin.filter_product') }}</h3>
                        <div class="space-y-4">
                            <!-- Main Category Select -->
                            <div>
                                <x-input-label for="main_category_select" :value="__('Select Main Category')" />
                                <x-select-input name="main_category_id" id="main_category_select" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                                    onchange="document.getElementById('searchForm').submit();">
                                    <option value="">-- {{ __('admin.select_main_category') }} --</option>
                                    @foreach($main_categories as $main_category)
                                    <option value="{{ $main_category->main_category_id }}" {{ request('main_category_id') == $main_category->main_category_id ? 'selected' : '' }}>
                                        {{ $main_category->main_category_name }}
                                    </option>
                                    @endforeach
                                </x-select-input>
                            </div>

                            <!-- Sub Category Select -->
                            <div class="mt-2">
                                <x-input-label for="sub_category_select" :value="__('Select Sub Category')" />
                                <x-select-input name="sub_category_id" id="sub_category_select" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                                    onchange="document.getElementById('searchForm').submit();">
                                    <option value="">-- {{ __('admin.select_sub_category') }} --</option>
                                    @foreach($sub_categories as $sub_category)
                                    <option value="{{ $sub_category->sub_category_id }}" {{ request('sub_category_id') == $sub_category->sub_category_id ? 'selected' : '' }}>
                                        {{ $sub_category->sub_category_name }}
                                    </option>
                                    @endforeach
                                </x-select-input>
                            </div>

                            <!-- Search Box -->
                            <div>
                                <x-input-label for="search_word" :value="__('admin.search')" />
                                <x-text-input id="search_word" name="search_word" type="text" class="mt-1 block w-full"
                                    placeholder="{{ __('admin.search_by_name_or_keyword') }}" value="{{ request('search_word') }}" />
                            </div>

                            <!-- Submit Button -->
                            <div>
                                <x-primary-button class="mt-1">{{ __('admin.search') }}</x-primary-button>
                            </div>

                            <!-- Hidden barcode scanner input -->
                            <input
                                type="text"
                                id="barcodeInput"
                                x-ref="barcodeInput"
                                class="absolute opacity-0 w-0 h-0"
                                autofocus
                                @keydown.enter.prevent="handleBarcodeScan($event.target.value); $event.target.value = ''">
                        </div>
                    </form>

                    <div class="bg-white shadow-sm sm:rounded-lg p-4">
                        <h3 class="text-lg font-bold">{{ __('admin.product_list') }}</h3>
                        {{ $filteredProducts->appends(request()->query())->links() }}

                        <!-- Table headers placed above categories -->
                        <table class="w-full text-sm text-left text-gray-500 mt-4 mb-4">
                            <thead class="bg-gray-50 font-medium text-gray-900 uppercase">
                                <tr>
                                    <th class="px-6 py-4 text-start">{{ __('admin.name') }}</th>
                                    <th class="px-6 py-4 text-center">{{ __('admin.stock') }}</th>
                                    <th class="px-6 py-4 text-end">{{ __('admin.action') }}</th>
                                </tr>
                            </thead>
                        </table>

                        <!-- Group products by main category -->
                        @foreach($main_categories as $main_category)
                        @php
                        $categoryProducts = $filteredProducts->where('main_category_id', $main_category->main_category_id);
                        @endphp

                        @if($categoryProducts->count() > 0)
                        <div class="mt-2 mb-6">
                            <h4 class="font-bold text-lg bg-gray-100 p-2 rounded">
                                {{ $main_category->main_category_name }}
                            </h4>
                            <table class="w-full text-sm text-left text-gray-500 mt-2">
                                <tbody>
                                    @foreach($categoryProducts as $product)
                                    <tr class="border-b border-gray-200 hover:bg-gray-100 cursor-pointer">
                                        <td class="px-6 py-4 text-start">{{ $product->product_name }}</td>
                                        <td class="px-6 py-4 text-center">{{ $product->product_qty }}</td>
                                        <td class="px-6 py-4 text-end">
                                            <button
                                                class="px-3 py-2 bg-blue-500 text-white rounded"
                                                @click="addToCart({{ $product->product_id }}, '{{ $product->product_name }}', {{ $product->product_qty }})"
                                                :disabled="cart[{{ $product->product_id }}]?.qty >= 1"
                                                :class="cart[{{ $product->product_id }}]?.qty >= 1 ? 'opacity-50 cursor-not-allowed' : ''">
                                                {{ __('admin.add') }}
                                            </button>
                                            <button class="px-3 py-2 bg-green-500 text-white rounded" onclick="window.location='{{ route('product.view', ['product_id' => $product->product_id]) }}'">
                                                {{ __('admin.view') }}
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                        @endforeach

                        {{ $filteredProducts->appends(request()->query())->links() }}
                    </div>
                </div>

                <!-- Right Section (Cart Sidebar) -->
                <div class="w-2/5 bg-white shadow-sm sm:rounded-lg p-4">
                    <h3 class="text-lg font-bold mb-4">{{ __('admin.cart') }}</h3>
                    <template x-if="Object.keys(cart).length > 0">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="bg-gray-50 font-medium text-gray-900 uppercase">
                                <tr>
                                    <th class="px-6 py-4">{{ __('admin.product') }}</th>
                                    <th class="px-6 py-4">{{ __('admin.qty') }}</th>
                                    <th class="px-6 py-4">{{ __('admin.price') }}</th>
                                    <th class="px-6 py-4">{{ __('admin.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, id) in cart" :key="id">
                                    <tr class="border-b border-gray-200">
                                        <td class="px-6 py-4" x-text="item.name"></td>
                                        <td class="px-6 py-4" x-text="item.qty"></td>
                                        <td class="px-6 py-4">
                                            <span x-text="item.price * item.qty"></span>
                                            <span x-text="item.currency_type == 0 ? 'THB' : 'MMK'"></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button class="px-3 py-2 bg-red-500 text-white rounded" @click="removeFromCart(id)">-</button>
                                            <button class="px-3 py-2 bg-blue-500 text-white rounded ml-2"
                                                @click="addToCart(id, item.name, item.stock)"
                                                :disabled="item.qty >= item.stock"
                                                :class="item.qty >= item.stock ? 'opacity-50 cursor-not-allowed' : ''">+</button>
                                            <!-- Currency Convert Button -->
                                            <button class="px-3 py-2 bg-green-500 text-white rounded mt-2"
                                                @click="convertCurrency(id)">
                                                {{ __('admin.convert') }}
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </template>
                    <p x-show="Object.keys(cart).length === 0" class="text-gray-500 text-center">{{ __('admin.empty_cart') }}</p>

                    <template x-if="errorMessage">
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline" x-text="errorMessage"></span>
                        </div>
                    </template>

                    <!-- Total Amount Preview -->
                    <template x-if="Object.keys(cart).length > 0">
                        <div class="mt-4">
                            <p x-show="totalTHB > 0">Total THB: <span x-text="totalTHB.toFixed(2)"></span></p>
                            <p x-show="totalMMK > 0">Total MMK: <span x-text="totalMMK.toFixed(2)"></span></p>

                            <!-- Discount Checkboxes -->
                            <div x-show="totalTHB > 0" class="mt-2">
                                <label class="flex items-center">
                                    <input type="checkbox" x-model="applyDiscountTHB" class="mr-2">
                                    Apply THB Discount
                                </label>
                                <input type="number" x-show="applyDiscountTHB" x-model="discountTHB"
                                    class="border p-2 mt-1 w-full" placeholder="Enter discount in THB"
                                    @input="validateDiscount">
                            </div>

                            <div x-show="totalMMK > 0" class="mt-2">
                                <label class="flex items-center">
                                    <input type="checkbox" x-model="applyDiscountMMK" class="mr-2">
                                    Apply MMK Discount
                                </label>
                                <input type="number" x-show="applyDiscountMMK" x-model="discountMMK"
                                    class="border p-2 mt-1 w-full" placeholder="Enter discount in MMK"
                                    @input="validateDiscount">
                            </div>
                        </div>
                    </template>

                    <!-- Order Preview Modal -->
                    <template x-if="Object.keys(cart).length > 0">
                        <div x-show="showOrderPreview" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center">
                            <div class="bg-white p-6 rounded shadow-lg w-5/6">
                                <h2 class="text-xl font-bold mb-4">Order Preview</h2>
                                <table class="w-full text-left">
                                    <thead>
                                        <tr>
                                            <th class="border px-4 py-2">Product</th>
                                            <th class="border px-4 py-2">Qty</th>
                                            <th class="border px-4 py-2">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(item, id) in cart" :key="id">
                                            <tr>
                                                <td class="border px-4 py-2">
                                                    <p x-show="item.type != 0"><span x-text="item.name"></span></p>
                                                    <p x-show="item.type == 0">
                                                        <span x-text="item.brand"></span>,
                                                        <span x-text="item.model"></span>,
                                                        <span x-text="item.color"></span>,
                                                        <span x-text="item.ram"></span>,
                                                        <span x-text="item.rom"></span>
                                                        <br>
                                                        <span x-text="item.code"></span>
                                                    </p>
                                                </td>
                                                <td class="border px-4 py-2" x-text="item.qty"></td>
                                                <td class="border px-4 py-2">
                                                    <span x-text="item.price * item.qty"></span>
                                                    <span x-text="item.currency_type == 0 ? 'THB' : 'MMK'"></span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>

                                <!-- Total and Discounts -->
                                <div class="mt-4">
                                    <p x-show="totalTHB > 0" class="font-bold text-blue-500">Total: <span x-text="totalTHB.toFixed(2)"></span> THB</p>
                                    <p x-show="totalMMK > 0" class="font-bold text-blue-500">Total: <span x-text="totalMMK.toFixed(2)"></span> MMK</p>
                                    <p x-show="discountTHB > 0" class="text-red-500">Discount: <span x-text="applyDiscountTHB ? discountTHB : 0"></span> THB</p>
                                    <p x-show="discountMMK > 0" class="text-red-500">Discount: <span x-text="applyDiscountMMK ? discountMMK : 0"></span> MMK</p>
                                    <p x-show="finalTotalTHB > 0" class="font-bold">Final Amount: <span x-text="finalTotalTHB"></span> THB</p>
                                    <p x-show="finalTotalMMK > 0" class="font-bold">Final Amount: <span x-text="finalTotalMMK"></span> MMK</p>
                                </div>

                                <div class="mt-4 flex justify-end">
                                    <button @click="showOrderPreview = false" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Cancel</button>
                                    <button @click="submitOrder()" class="px-4 py-2 bg-green-500 text-white rounded">Confirm Order</button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Open Preview Modal -->
                    <template x-if="Object.keys(cart).length > 0">
                        <button
                            @click="showOrderPreview = true"
                            :disabled="isPreviewButtonDisabled"
                            class="w-full mt-4 px-4 py-2 bg-blue-500 text-white rounded"
                            :class="isPreviewButtonDisabled ? 'opacity-50 cursor-not-allowed' : ''">
                            Preview Order
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    const orderCreateUrl = "{{ route('order.create') }}";
    const orderSummaryUrl = "{{ route('order.view', ['order_id' => '__ORDER_ID__']) }}";

    function cartHandler() {
        return {
            cart: {},
            totalTHB: 0,
            totalMMK: 0,
            discountTHB: 0,
            discountMMK: 0,
            applyDiscountTHB: false,
            applyDiscountMMK: false,
            showOrderPreview: false,
            errorMessage: '',
            currencyRates: {
                THB: "{{ $currecny_rate->thb_rate }}",
                MMK: "{{ $currecny_rate->mmk_rate }}"
            },

            // Convert currency for a specific item in the cart
            convertCurrency(productId) {
                const item = this.cart[productId];
                if (!item) return;

                // Toggle currency type (0 = THB, 1 = MMK)
                item.currency_type = item.currency_type == 0 ? 1 : 0;

                // Convert the price based on the new currency type
                if (item.currency_type == 1) {
                    // Convert from THB to MMK
                    item.price = item.price * this.currencyRates.MMK;
                } else {
                    // Convert from MMK to THB
                    item.price = item.price / this.currencyRates.MMK;
                }
                item.price = item.price.toFixed(2);
                // Recalculate totals
                this.calculateTotals();
            },

            // Recalculate total amounts (THB and MMK)
            calculateTotals() {
                this.totalTHB = 0;
                this.totalMMK = 0;

                Object.values(this.cart).forEach(item => {
                    if (item.currency_type == 0) {
                        this.totalTHB += item.price * item.qty;
                    } else {
                        this.totalMMK += item.price * item.qty;
                    }
                });
            },

            get finalTotalTHB() {
                return this.totalTHB - (this.applyDiscountTHB ? this.discountTHB : 0);
            },

            get finalTotalMMK() {
                return this.totalMMK - (this.applyDiscountMMK ? this.discountMMK : 0);
            },

            get isPreviewButtonDisabled() {
                return (
                    (this.applyDiscountTHB && this.discountTHB > this.totalTHB) ||
                    (this.applyDiscountMMK && this.discountMMK > this.totalMMK)
                );
            },

            validateDiscount() {
                this.errorMessage = ''; // Clear any previous error message

                if (this.applyDiscountTHB && this.discountTHB > this.totalTHB) {
                    this.errorMessage = 'Discount amount cannot be greater than the total amount in THB.';
                    return false;
                }

                if (this.applyDiscountMMK && this.discountMMK > this.totalMMK) {
                    this.errorMessage = 'Discount amount cannot be greater than the total amount in MMK.';
                    return false;
                }

                return true;
            },

            addToCart(productId, productName, stock) {
                fetch("{{ route('cart.add') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: 1,
                            stock: stock,
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.fetchCart(); // Refresh cart
                        }
                    })
                    .catch(error => console.error(error));
            },

            removeFromCart(productId) {
                fetch("{{ route('cart.remove') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            product_id: productId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.fetchCart(); // Refresh cart
                        }
                    })
                    .catch(error => console.error(error));
            },

            fetchCart() {
                fetch("{{ route('cart.get') }}")
                    .then(response => response.json())
                    .then(data => {
                        // Ensure each item has a currency_type property (default to THB)
                        Object.values(data.cart).forEach(item => {
                            if (item.currency_type === undefined) {
                                item.currency_type = 0; // 0 = THB, 1 = MMK
                            }
                        });
                        this.cart = data.cart;
                        this.calculateTotals(); // Recalculate totals after fetching cart
                        this.totalMMK = data.total_mmk;
                        this.totalTHB = data.total_thb;
                    })
                    .catch(error => console.error(error));
            },

            submitOrder() {
                const cartWithProductId = Object.keys(this.cart).map(productId => {
                    return {
                        product_id: productId, // Include product_id
                        ...this.cart[productId],
                    };
                });

                fetch(orderCreateUrl, {
                        method: 'post',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            cart: cartWithProductId, // Send cart with product_id
                            discount_thb_amount: this.applyDiscountTHB ? this.discountTHB : 0,
                            discount_mmk_amount: this.applyDiscountMMK ? this.discountMMK : 0,
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.cart = {};
                            window.location.href = orderSummaryUrl.replace('__ORDER_ID__', data.order.order_id);
                        } else {
                            alert('Something went wrong.');
                        }
                    })
                    .catch(error => console.error(error));
            },

            // Modified barcode handling
            handleBarcodeScan(barcode) {
                if (!barcode.trim()) return;

                fetch("{{ route('product.scan') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            product_code: barcode
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.product) {
                            this.addToCart(
                                data.product.product_id,
                                data.product.product_name,
                                data.product.product_qty
                            );

                            // Show visual feedback instead of alert
                            this.showScanFeedback('Product added: ' + data.product.product_name);
                        } else {
                            this.showScanFeedback('Product not found', true);
                        }
                        this.$refs.barcodeInput.focus();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showScanFeedback('Scan error', true);
                        this.$refs.barcodeInput.focus();
                    });
            },

            showScanFeedback(message, isError = false) {
                // Create or reuse a feedback element
                let feedback = document.getElementById('scanFeedback');

                if (!feedback) {
                    feedback = document.createElement('div');
                    feedback.id = 'scanFeedback';
                    feedback.className = 'fixed bottom-4 right-4 p-4 rounded-lg shadow-lg z-50';
                    document.body.appendChild(feedback);
                }

                feedback.textContent = message;
                feedback.className = `fixed bottom-4 right-4 p-4 rounded-lg shadow-lg z-50 ${isError ? 'bg-red-500 text-white' : 'bg-green-500 text-white'}`;

                // Auto-hide after 2 seconds
                setTimeout(() => {
                    feedback.classList.add('opacity-0', 'transition-opacity', 'duration-500');
                    setTimeout(() => feedback.remove(), 500);
                }, 2000);
            },

            init() {
                this.fetchCart();

                // Focus the hidden input on page load
                this.$nextTick(() => {
                    this.$refs.barcodeInput.focus();

                    // // Re-focus when clicking anywhere if focus is lost
                    // document.addEventListener('click', () => {
                    //     this.$refs.barcodeInput.focus();
                    // });
                });
            }
        };
    }
</script>