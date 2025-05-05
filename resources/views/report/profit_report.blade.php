<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('Profit Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('report.profit') }}">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Start Picker -->
                    <div>
                        <label for="start_date" class="block font-medium text-gray-700">Select Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="w-full mt-1 p-2 border rounded-md"
                            value="{{ request('start_date') ?? now()->toDateString() }}">
                    </div>

                    <!-- End Picker -->
                    <div>
                        <label for="end_date" class="block font-medium text-gray-700">Select End Date</label>
                        <input type="date" id="end_date" name="end_date" class="w-full mt-1 p-2 border rounded-md"
                            value="{{ request('end_date') ?? now()->toDateString() }}">
                    </div>
                </div>

                <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md">Generate Report</button>
            </form>

            <!-- Profit Report Table -->
            @if(isset($reportData))
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold">Daily Report</h3>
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
                                </td>
                                <td class="border border-gray-300 p-2">
                                    {{ $product['total_profit'] }} {{ $currency }}
                                </td>
                            </tr>
                            @endforeach

                            <tr class="bg-gray-200 font-semibold">
                                <td colspan="2" class="border border-gray-300 p-2 text-right">Total:</td>
                                <td class="border border-gray-300 p-2">
                                    <p>{{ $order['total_thb_amount'] ?? '0.00 THB' }}</p>
                                    <p>{{ $order['total_mmk_amount'] ?? '0.00 MMK' }}</p>
                                    <p class="text-red-500">{{ $order['discount_thb_amount'] ?? '0.00' }} THB</p>
                                    <p class="text-red-500">{{ $order['discount_mmk_amount'] ?? '0.00' }} THB</p>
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