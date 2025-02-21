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
                    <!-- Date Picker -->
                    <div>
                        <label for="date" class="block font-medium text-gray-700">Select Date</label>
                        <input type="date" id="date" name="date" class="w-full mt-1 p-2 border rounded-md"
                               value="{{ request('date') ?? now()->toDateString() }}">
                    </div>

                    <!-- Month Picker -->
                    <div>
                        <label for="month" class="block font-medium text-gray-700">Select Month</label>
                        <input type="month" id="month" name="month" class="w-full mt-1 p-2 border rounded-md"
                               value="{{ request('month') ?? now()->format('Y-m') }}">
                    </div>

                    <!-- Year Picker -->
                    <div>
                        <label for="year" class="block font-medium text-gray-700">Select Year</label>
                        <select id="year" name="year" class="w-full mt-1 p-2 border rounded-md">
                            @foreach (range(now()->year - 1, now()->year + 10) as $year)
                                <option value="{{ $year }}" {{ (request('year') == $year) ? 'selected' : (now()->year == $year ? 'selected' : '') }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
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
                                    <tr>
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