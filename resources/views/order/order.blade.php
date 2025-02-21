<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Order Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4 text-center">Order Summary</h3>

                <!-- Order Details -->
                <div class="border p-4 mb-4 rounded-lg">
                    <p><strong>Order Code:</strong> {{ $order->order_code }}</p>
                    <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, H:i A') }}</p>
                    <p><strong>Cashier:</strong> {{ $user->name }}</p>
                </div>

                <!-- THB Products -->
                @php
                    $thbItems = array_filter($order->cart_data, fn($item) => $item['currency_type'] == 0);
                @endphp

                @if(count($thbItems) > 0)
                    <h3 class="text-xl font-bold mt-4">THB Products</h3>
                    @foreach($thbItems as $item)
                        <div class="border-b-2 border-dashed">
                            <div class="flex justify-between">
                                <p class="font-bold">Name</p>
                                <p class="text-right">{{ $item['product_name'] }}</p>
                            </div>
                            @if($item['product_type'] == 0)
                            <div class="flex justify-between">
                                <p class="font-bold">IMEI</p>
                                <p>{{ $item['product_code'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Brand</p>
                                <p>{{ $item['product_brand'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Model</p>
                                <p>{{ $item['product_model'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Color</p>
                                <p>{{ $item['product_color'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Ram</p>
                                <p>{{ $item['product_ram'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Storage</p>
                                <p>{{ $item['product_rom'] }}</p>
                            </div>
                            @endif
                            <div class="flex justify-between">
                                <p class="font-bold">Quantity</p>
                                <p class="text-right">{{ $item['product_quantity'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Price (THB)</p>
                                <p class="text-right">{{ number_format($item['product_price'], 2) }} THB</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Total Amount (THB)</p>
                                <p class="text-right">{{ number_format($item['total'], 2) }} THB</p>
                            </div>
                        </div>
                    @endforeach
                    <div class="flex justify-between">
                        <p class="font-bold">Net Total Amount (THB)</p>
                        <p class="font-bold text-right">{{ number_format($order->total_thb_amount, 2) }} THB</p>
                    </div>
                @endif

                <!-- MMK Products -->
                @php
                    $mmkItems = array_filter($order->cart_data, fn($item) => $item['currency_type'] == 1);
                @endphp

                @if(count($mmkItems) > 0)
                    <h3 class="text-xl font-bold mt-6">MMK Products</h3>
                    @foreach($mmkItems as $item)
                        <div class="border-b-2 border-dashed">
                            <div class="flex justify-between">
                                <p class="font-bold">Name</p>
                                <p class="text-right">{{ $item['product_name'] }}</p>
                            </div>
                            @if($item['product_type'] == 0)
                            <div class="flex justify-between">
                                <p class="font-bold">Brand</p>
                                <p>{{ $item['product_brand'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Model</p>
                                <p>{{ $item['product_model'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Ram</p>
                                <p>{{ $item['product_ram'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Storage</p>
                                <p>{{ $item['product_rom'] }}</p>
                            </div>
                            @endif
                            <div class="flex justify-between">
                                <p class="font-bold">Quantity</p>
                                <p class="text-right">{{ $item['product_quantity'] }}</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Price (MMK)</p>
                                <p class="text-right">{{ number_format($item['product_price'], 2) }} MMK</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-bold">Total Amount (MMK)</p>
                                <p class="text-right">{{ number_format($item['total'], 2) }} MMK</p>
                            </div>
                        </div>
                    @endforeach
                    <div class="flex justify-between">
                        <p class="font-bold">Net Total Amount (MMK)</p>
                        <p class="font-bold text-right">{{ number_format($order->total_mmk_amount, 2) }} MMK</p>
                    </div>
                @endif

                <!-- Print Button -->
                <div class="mt-6 text-center">
                    <button onclick="window.print()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Print Voucher
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>