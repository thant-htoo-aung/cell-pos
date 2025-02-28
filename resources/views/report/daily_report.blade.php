<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('Daily Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Daily Report Table -->
            @if(isset($reportData))
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold">Profit Report</h3>
                    {{ $reportData->appends(request()->query())->links() }}
                    <table class="w-full border-collapse border border-gray-300 mt-4 mb-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">Order Code</th>
                                <th class="border border-gray-300 p-2">Order Date</th>
                                <th class="border border-gray-300 p-2">Product Name</th>
                                <th class="border border-gray-300 p-2">Quantity</th>
                                <th class="border border-gray-300 p-2">Total Sales</th>
                                <th class="border border-gray-300 p-2">Total Cost</th>
                                <th class="border border-gray-300 p-2">Total Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reportData as $order)
                            @php $rowspan = count($order['products']); @endphp
                            <tr>
                                <td rowspan="{{ $rowspan + 1 }}" class="border border-gray-300 p-2">{{ $order['order_code'] }}</td>
                                <td rowspan="{{ $rowspan + 1 }}" class="border border-gray-300 p-2">{{ $order['order_date'] }}</td>

                                @foreach ($order['products'] as $index => $product)
                                @php
                                    if($product['currency_type'] == 0){
                                        $currency = 'THB';
                                    }else{
                                        $currency = 'MMK';
                                    }
                                @endphp
                                @if($index > 0)
                                <tr> @endif
                                    <td class="border border-gray-300 p-2">{{ $product['product_name'] }}</td>
                                    <td class="border border-gray-300 p-2">{{ $product['product_qty'] }}</td>
                                    <td class="border border-gray-300 p-2">
                                        {{ $product['total_sales'] }} {{ $currency }}
                                    </td>
                                    <td class="border border-gray-300 p-2">
                                        {{ $product['total_cost'] }} {{ $currency }}
                                    <td class="border border-gray-300 p-2">
                                        {{ $product['total_profit'] }} {{ $currency }}
                                    </td>
                                </tr>
                                @endforeach

                            <tr class="bg-gray-200 font-semibold">
                                <td colspan="2" class="border border-gray-300 p-2 text-right">Total:</td>
                                <td class="border border-gray-300 p-2">
                                    <p>{{ $order['total_sales_thb'] ?? '0.00 THB' }}</p>
                                    <p>{{ $order['total_sales_mmk'] ?? '0.00 MMK' }}</p>
                                </td>
                                <td class="border border-gray-300 p-2">
                                    <p>{{ $order['total_cost_thb'] ?? '0.00 THB' }}</p>
                                    <p>{{ $order['total_cost_mmk'] ?? '0.00 MMK' }}</p>
                                </td>
                                <td class="border border-gray-300 p-2">
                                    <p>{{ $order['total_profit_thb'] ?? '0.00 THB' }}</p>
                                    <p>{{ $order['total_profit_mmk'] ?? '0.00 MMK' }}</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $reportData->appends(request()->query())->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>