<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.yearly_report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Year Selection Form -->
            <form method="GET" action="{{ route('report.yearly') }}" class="mb-6" id="searchForm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="year" class="block font-medium text-gray-700">{{ __('admin.select_year') }}r</label>
                        <select id="year" name="year" class="w-full mt-1 p-2 border rounded-md" onchange="document.getElementById('searchForm').submit();">
                            @foreach (range(now()->year - 5, now()->year + 5) as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>

            <!-- Yearly Report Table -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">{{ __('admin.monthly_breakdown_for') }} {{ $year }}</h3>

                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="border border-gray-300 p-2">{{ __('admin.month') }} </th>
                                <th class="border border-gray-300 p-2 text-right">{{ __('admin.total_sale') }} (THB)</th>
                                <th class="border border-gray-300 p-2 text-right">{{ __('admin.total_sale') }} (MMK)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthlyReportData as $data)
                                <tr>
                                    <td class="border border-gray-300 p-2">{{ $data['month'] }}</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ $data['total_sales_thb'] }}</td>
                                    <td class="border border-gray-300 p-2 text-right">{{ $data['total_sales_mmk'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Overall Sales Summary -->
                    <div class="mt-6 p-4 bg-gray-200 rounded-md text-right">
                        <h3 class="text-lg font-semibold">{{ __('admin.overall_annual_total') }}</h3>
                        <p class="font-semibold">{{ __('admin.total_sale') }} (THB): {{ $annualTotalSalesTHB }}</p>
                        <p class="font-semibold">{{ __('admin.total_sale') }} (MMK): {{ $annualTotalSalesMMK }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>