<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="cartHandler()" x-init="init()">
            <div class="flex">
                <!-- Left Section (Product Table) -->
                <div class="w-2/3 pr-4">
                    <form method="GET" action="{{ route('dashboard') }}" id="searchForm" class="mb-6 p-4 bg-white shadow-sm sm:rounded-lg">
                        <h3 class="text-lg font-bold mb-4">Filter Products</h3>
                        <div class="space-y-4">
                            <!-- Main Category Select -->
                            <div>
                                <x-input-label for="main_category_select" :value="__('Select Main Category')" />
                                <x-select-input name="main_category_id" id="main_category_select" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                                    onchange="document.getElementById('searchForm').submit();">
                                    <option value="">-- Select Main Category --</option>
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
                                    <option value="">-- Select Sub Category --</option>
                                    @foreach($sub_categories as $sub_category)
                                    <option value="{{ $sub_category->sub_category_id }}" {{ request('sub_category_id') == $sub_category->sub_category_id ? 'selected' : '' }}>
                                        {{ $sub_category->sub_category_name }}
                                    </option>
                                    @endforeach
                                </x-select-input>
                            </div>

                            <!-- Search Box -->
                            <div>
                                <x-input-label for="search_word" :value="__('Search')" />
                                <x-text-input id="search_word" name="search_word" type="text" class="mt-1 block w-full"
                                    placeholder="Search by name or keyword" value="{{ request('search_word') }}" />
                            </div>

                            <!-- Submit Button -->
                            <div>
                                <x-primary-button class="mt-1">Search</x-primary-button>
                            </div>
                        </div>
                    </form>

                    <div class="bg-white shadow-sm sm:rounded-lg p-4">
                        <h3 class="text-lg font-bold">Product List</h3>
                        {{ $filteredProducts->appends(request()->query())->links() }}
                        <table class="w-full text-sm text-left text-gray-500 mt-4 mb-4">
                            <thead class="bg-gray-50 font-medium text-gray-900 uppercase">
                                <tr>
                                    <th class="px-6 py-4">Name</th>
                                    <th class="px-6 py-4">IMEI</th>
                                    <th class="px-6 py-4">Stock</th>
                                    <th class="px-6 py-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($filteredProducts as $product)
                                <tr class="border-b border-gray-200 hover:bg-gray-100 cursor-pointer">
                                    <td class="px-6 py-4">{{ $product->product_name }}</td>
                                    <td class="px-6 py-4">{{ $product->product_code }}</td>
                                    <td class="px-6 py-4">{{ $product->product_qty }}</td>
                                    <td class="px-6 py-4">
                                        <button
                                            class="px-3 py-2 bg-blue-500 text-white rounded"
                                            @click="addToCart({{ $product->product_id }}, '{{ $product->product_name }}', {{ $product->product_qty }})"
                                            :disabled="cart[{{ $product->product_id }}]?.qty >= 1"
                                            :class="cart[{{ $product->product_id }}]?.qty >= 1 ? 'opacity-50 cursor-not-allowed' : ''">
                                            Add
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $filteredProducts->appends(request()->query())->links() }}
                    </div>
                </div>

                <!-- Right Section (Cart Sidebar) -->
                <div class="w-1/3 bg-white shadow-sm sm:rounded-lg p-4">
                    <h3 class="text-lg font-bold mb-4">Your Cart</h3>
                    <template x-if="Object.keys(cart).length > 0">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="bg-gray-50 font-medium text-gray-900 uppercase">
                                <tr>
                                    <th class="px-6 py-4">Product</th>
                                    <th class="px-6 py-4">Qty</th>
                                    <th class="px-6 py-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, id) in cart" :key="id">
                                    <tr class="border-b border-gray-200">
                                        <td class="px-6 py-4" x-text="item.name"></td>
                                        <td class="px-6 py-4" x-text="item.qty"></td>
                                        <td class="px-6 py-4">
                                            <button class="px-3 py-2 bg-red-500 text-white rounded" @click="removeFromCart(id)">-</button>
                                            <button class="px-3 py-2 bg-blue-500 text-white rounded ml-2"
                                                @click="addToCart(id, item.name, item.stock)"
                                                :disabled="item.qty >= item.stock"
                                                :class="item.qty >= item.stock ? 'opacity-50 cursor-not-allowed' : ''">+</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </template>
                    <p x-show="Object.keys(cart).length === 0" class="text-gray-500 text-center">Cart is empty.</p>

                    <!-- Total Amount Preview -->
                    <div x-show="Object.keys(cart).length !== 0" class="mt-4">
                        <p>Total THB: <span x-text="totalTHB"></span></p>
                        <p >Total MMK: <span x-text="totalMMK"></span></p>
                    </div>

                    <!-- Order Confirm Button -->
                    <template x-if="Object.keys(cart).length > 0">
                        <button @click="submitOrder()" class="w-full mt-4 px-4 py-2 bg-green-500 text-white rounded">
                            Confirm Order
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
                        this.cart = data.cart;
                        this.totalMMK = data.total_mmk;
                        this.totalTHB = data.total_thb;
                    })
                    .catch(error => console.error(error));
            },

            submitOrder() {
                if (Object.keys(this.cart).length === 0) return;

                fetch(orderCreateUrl, {
                        method: 'post',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            cart: this.cart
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

            init() {
                this.fetchCart();
            }
        };
    }
</script>