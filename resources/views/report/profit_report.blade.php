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
                        <h3 class="text-lg font-semibold">Profit Report</h3>
                        {{ $reportData->appends(request()->query())->links() }}
                        <table class="w-full border-collapse border border-gray-300 mt-4 mb-4">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 p-2">Name</th>
                                    <th class="border border-gray-300 p-2">Quantity</th>
                                    <th class="border border-gray-300 p-2">Total Cost</th>
                                    <th class="border border-gray-300 p-2">Total Sales</th>
                                    <th class="border border-gray-300 p-2">Total Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reportData as $report)
                                    <tr class="hover:bg-gray-100 cursor-pointer">
                                        <td class="border border-gray-300 p-2">{{ $report['product_name'] }}</td>
                                        <td class="border border-gray-300 p-2">{{ $report['product_qty'] }}</td>
                                        <td class="border border-gray-300 p-2">{{ $report['total_cost'] }}</td>
                                        <td class="border border-gray-300 p-2">{{ $report['total_sales'] }}</td>
                                        <td class="border border-gray-300 p-2">{{ $report['total_profit'] }}</td>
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