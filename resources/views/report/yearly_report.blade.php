<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('Yearly Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Year Selection Form -->
            <form method="GET" action="{{ route('report.yearly') }}" class="mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="year" class="block font-medium text-gray-700">Select Year</label>
                        <select id="year" name="year" class="w-full mt-1 p-2 border rounded-md">
                            @foreach (range(now()->year - 5, now()->year + 5) as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Generate Report
                </button>
            </form>

            <!-- Yearly Report Table -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Monthly Breakdown for {{ $year }}</h3>

                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="border border-gray-300 p-2">Month</th>
                                <th class="border border-gray-300 p-2 text-right">Total Sales (THB)</th>
                                <th class="border border-gray-300 p-2 text-right">Total Sales (MMK)</th>
                                <th class="border border-gray-300 p-2 text-right">Total Profit (THB)</th>
                                <th class="border border-gray-300 p-2 text-right">Total Profit (MMK)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthlyReportData as $data)
                                <tr>
                                    <td class="border border-gray-300 p-2">{{ $data['month'] }}</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ number_format($data['total_sales_thb'], 2) }} THB</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ number_format($data['total_sales_mmk'], 2) }} MMK</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ number_format($data['total_profit_thb'], 2) }} THB</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ number_format($data['total_profit_mmk'], 2) }} MMK</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Overall Sales Summary -->
                    <div class="mt-6 p-4 bg-gray-200 rounded-md text-right">
                        <h3 class="text-lg font-semibold">Overall Annual Totals</h3>
                        <p class="font-semibold">Total Sales (THB): {{ $annualTotalSalesTHB }}</p>
                        <p class="font-semibold">Total Sales (MMK): {{ $annualTotalSalesMMK }}</p>
                        <p class="font-semibold mt-2">Total Profit (THB): {{ $annualTotalProfitTHB }}</p>
                        <p class="font-semibold">Total Profit (MMK): {{ $annualTotalProfitMMK }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>