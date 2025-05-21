<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Order Detail') }}
        </h2>
    </x-slot>

    <div class="py-12" id="printable-area">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4 text-center">{{ $setting->shop_name }}</h3>

                <!-- Order Details -->
                <div class="border p-4 mb-4 rounded-lg flex justify-between gap-4">
                    <!-- Left Column -->
                    <div class="w-full md:w-1/2">
                        <p><strong>Email:</strong> {{ $setting->email }}</p>
                        <p><strong>Phone:</strong> {{ $setting->shop_ph1 }}</p>
                        <p><strong>Address:</strong> {{ $setting->shop_address }}</p>
                    </div>

                    <!-- Right Column -->
                    <div class="w-full md:w-1/2">
                        <p><strong>Order Code:</strong> {{ $order->order_code }}</p>
                        <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, H:i A') }}</p>
                        <p><strong>Cashier:</strong> {{ $user->name }}</p>
                    </div>
                </div>

                <!-- THB Products -->
                @php
                $thbItems = $order->order_detail->where('currency_type', 0);
                @endphp

                @if($thbItems->isNotEmpty())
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
                            <td class="border border-gray-300 px-4 py-2">
                                <p><strong>Name:</strong> {{ $item->product_name }}</p>
                                @if($item->product_type == 0)
                                <p><strong>IMEI:</strong> {{ $item->product_code }}</p>
                                <p><strong>Brand:</strong> {{ $item->product_brand }}</p>
                                <p><strong>Model:</strong> {{ $item->product_model }}</p>
                                <p><strong>Color:</strong> {{ $item->product_color }}</p>
                                <p><strong>Ram:</strong> {{ $item->product_ram }}</p>
                                <p><strong>Storage:</strong> {{ $item->product_rom }}</p>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $item->product_qty }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item->product_price, 2) }} THB</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">
                                {{ number_format($item->total, 2) }} THB
                                <br>
                                @if(!empty($item->converted_total) && $item->converted_total != 0)
                                <span class="text-red-500">{{ number_format($item->converted_total, 2) }} MMK</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(!empty($order->discount_mmk_amount) && $order->discount_mmk_amount != 0)
                <p class="mt-2 flex justify-end text-red-500"><strong>Discount Amount (THB):</strong> {{ number_format($order->discount_thb_amount, 2) }} THB</p>
                @endif
                <p class="mt-2 flex justify-end"><strong>Net Amount (THB):</strong> {{ number_format($order->total_thb_amount, 2) }} THB</p>
                @endif

                <!-- MMK Products -->
                @php
                $mmkItems = $order->order_detail->where('currency_type', 1);
                @endphp

                @if($mmkItems->isNotEmpty())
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
                            <td class="border border-gray-300 px-4 py-2">
                                <p><strong>Name:</strong> {{ $item->product_name }}</p>
                                @if($item->product_type == 0)
                                <p><strong>IMEI:</strong> {{ $item->product_code }}</p>
                                <p><strong>Brand:</strong> {{ $item->product_brand }}</p>
                                <p><strong>Model:</strong> {{ $item->product_model }}</p>
                                <p><strong>Color:</strong> {{ $item->product_color }}</p>
                                <p><strong>Ram:</strong> {{ $item->product_ram }}</p>
                                <p><strong>Storage:</strong> {{ $item->product_rom }}</p>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $item->product_qty }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item->product_price, 2) }} MMK</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">
                                {{ number_format($item->total, 2) }} MMK
                                <br>
                                @if(!empty($item->converted_total) && $item->converted_total != 0)
                                <span class="text-red-500">{{ number_format($item->converted_total, 2) }} THB</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(!empty($order->discount_mmk_amount) && $order->discount_mmk_amount != 0)
                <p class="mt-2 flex justify-end text-red-500"><strong>Discount Amount (MMK):</strong> {{ number_format($order->discount_mmk_amount, 2) }} MMK</p>
                @endif
                <p class="mt-2 flex justify-end"><strong>Net Amount (MMK):</strong> {{ number_format($order->total_mmk_amount, 2) }} MMK</p>
                @endif

                <h3 class="text-2xl font-bold mb-4 text-center">{{ $setting->shop_text }}</h3>

                <!-- Print Button -->
                <div class="mt-6 text-center">
                    <button id="print-btn" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Print Voucher
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    $(document).ready(function() {
        $("#print-btn").click(function() {
            var printContent = $("#printable-area").html();
            var originalContent = $("body").html();

            $("body").html(printContent);
            window.print();
            $("body").html(originalContent);
            location.reload(); // Restore the page after printing
        });
    });
</script>