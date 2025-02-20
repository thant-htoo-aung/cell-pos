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

                <!-- THB Products Table -->
                @php
                    $thbItems = array_filter($order->cart_data, fn($item) => $item['currency_type'] == 0);
                @endphp

                @if(count($thbItems) > 0)
                <h3 class="text-xl font-bold mt-4">THB Products</h3>
                <table class="w-full border-collapse border border-gray-300 mt-2">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2 text-left">Product</th>
                            <th class="border border-gray-300 px-4 py-2 text-center">Quantity</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Price (THB)</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Total Amount (THB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($thbItems as $item)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $item['product_name'] }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $item['product_quantity'] }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['product_price'], 2) }} THB</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['total'], 2) }} THB</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="mt-2 flex justify-end"><strong>Net THB Amount:</strong> {{ number_format($order->total_thb_amount, 2) }} THB</p>
                @endif

                <!-- MMK Products Table -->
                @php
                    $mmkItems = array_filter($order->cart_data, fn($item) => $item['currency_type'] == 1);
                @endphp

                @if(count($mmkItems) > 0)
                <h3 class="text-xl font-bold mt-6">MMK Products</h3>
                <table class="w-full border-collapse border border-gray-300 mt-2">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2 text-left">Product</th>
                            <th class="border border-gray-300 px-4 py-2 text-center">Quantity</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Price (MMK)</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Total Amount (MMK)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mmkItems as $item)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $item['product_name'] }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $item['product_quantity'] }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['product_price'], 2) }} MMK</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['total'], 2) }} MMK</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="mt-2 flex justify-end"><strong>Net MMK Amount:</strong> {{ number_format($order->total_mmk_amount, 2) }} MMK</p>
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