<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('Monthly Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('report.monthly') }}" id="searchForm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Month Picker -->
                    <div>
                        <label for="month" class="block font-medium text-gray-700">Select Month</label>
                        <input type="month" id="month" name="month" class="w-full mt-1 p-2 border rounded-md"
                               value="{{ request('month') ?? now()->format('Y-m') }}"  onchange="document.getElementById('searchForm').submit();">
                    </div>
                </div>
            </form>
            <!-- Daily Report Table -->
            @if(isset($reportData))
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold">Monthly Report</h3>
                    {{ $reportData->appends(request()->query())->links() }}
                    <table class="w-full border-collapse border border-gray-300 mt-4 mb-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">Order Code</th>
                                <th class="border border-gray-300 p-2">Order Date</th>
                                <th class="border border-gray-300 p-2">Total Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reportData as $order)
                            <tr>
                                <td class="border border-gray-300 p-2">{{ $order['order_code'] }}</td>
                                <td class="border border-gray-300 p-2">{{ $order['order_date'] }}</td>
                                <td class="border border-gray-300 p-2 text-right">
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
                        <h3 class="text-lg font-semibold">Overall Total Sales</h3>
                        <p>Total Sales (THB): {{ $overallTotalSalesTHB }}</p>
                        <p>Total Sales (MMK): {{ $overallTotalSalesMMK }}</p>
                    </div>
                    @endif
                    {{ $reportData->appends(request()->query())->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>