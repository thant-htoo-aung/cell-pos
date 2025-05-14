<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.daily_report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('report.daily') }}" id="searchForm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Date Picker -->
                    <div>
                        <label for="date" class="block font-medium text-gray-700">{{ __('admin.select_date') }}</label>
                        <input type="date" id="date" name="date" class="w-full mt-1 p-2 border rounded-md"
                            value="{{ request('date') ?? now()->toDateString() }}" onchange="document.getElementById('searchForm').submit();">
                    </div>
                </div>
            </form>

            <!-- Export CSV Button -->
            <a href="#" class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mt-4" id="export-daily-report">{{ __('admin.export_csv') }}</a>

            <!-- Daily Report Table -->
            @if(isset($reportData))
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold">{{ __('admin.daily_report') }}</h3>
                    {{ $reportData->appends(request()->query())->links() }}
                    <table class="w-full border-collapse border border-gray-300 mt-4 mb-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">{{ __('admin.order_code') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.order_date') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.product_name') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.qty') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.total_sale') }}</th>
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
                                $currency = $product['currency_type'] == 0 ? 'THB' : 'MMK';
                                $converted_currency = $product['currency_type'] == 0 ? 'MMK' : 'THB';
                                @endphp
                                @if($index > 0)
                            <tr> @endif
                                <td class="border border-gray-300 p-2">{{ $product['product_name'] }}</td>
                                <td class="border border-gray-300 p-2">{{ $product['product_qty'] }}</td>
                                <td class="border border-gray-300 p-2">
                                    {{ $product['total_sales'] }} {{ $currency }}
                                    <br>
                                    @if(!empty($product['converted_total']) && $product['converted_total'] != 0)
                                    <span class="text-blue-500">{{ $product['converted_total'] }} {{ $converted_currency }} ({{ __('admin.converted') }})</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach

                            <tr class="bg-gray-200 font-semibold">
                                <td colspan="2" class="border border-gray-300 p-2 text-right">{{ __('admin.total') }}:</td>
                                <td class="border border-gray-300 p-2">
                                    <p>{{ $order['total_thb_amount'] ?? '0.00 THB' }}</p>
                                    <p>{{ $order['total_mmk_amount'] ?? '0.00 MMK' }}</p>
                                    <p class="text-red-500">{{ $order['discount_thb_amount'] ?? '0.00' }} Discount</p>
                                    <p class="text-red-500">{{ $order['discount_mmk_amount'] ?? '0.00' }} Discount</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(isset($overallTotalSalesTHB) && isset($overallTotalSalesMMK))
                    <div class="mt-4 p-4 bg-gray-200 rounded-md text-right">
                        <h3 class="text-lg font-semibold">{{ __('admin.overall_total_sale') }}</h3>
                        <p>{{ __('admin.total_sale') }} (THB): {{ $overallTotalSalesTHB }}</p>
                        <p>{{ __('admin.total_sale') }} (MMK): {{ $overallTotalSalesMMK }}</p>
                    </div>
                    @endif
                    {{ $reportData->appends(request()->query())->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

<script>
    $(document).ready(function() {
        $("#export-daily-report").click(function(e) {
            e.preventDefault(); // Prevent default link behavior

            let selectedDate = $("#date").val(); // Get the selected date

            if (!selectedDate) {
                alert("Please select a date first.");
                return;
            }

            let exportUrl = "{{ route('daily_report_csv') }}" + "?date=" + selectedDate;
            window.location.href = exportUrl; // Redirect to download CSV
        });
    });
</script>