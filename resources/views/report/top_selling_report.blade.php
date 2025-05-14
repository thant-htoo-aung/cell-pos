<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.top_selling_report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('report.top_selling') }}">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Start Picker -->
                    <div>
                        <label for="start_date" class="block font-medium text-gray-700">{{ __('admin.select_start_date') }}</label>
                        <input type="date" id="start_date" name="start_date" class="w-full mt-1 p-2 border rounded-md"
                               value="{{ request('start_date') ?? now()->toDateString() }}">
                    </div>

                    <!-- End Picker -->
                    <div>
                        <label for="end_date" class="block font-medium text-gray-700">{{ __('admin.select_end_date') }}</label>
                        <input type="date" id="end_date" name="end_date" class="w-full mt-1 p-2 border rounded-md"
                               value="{{ request('end_date') ?? now()->toDateString() }}">
                    </div>
                </div>

                <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md">{{ __('admin.generate_report') }}</button>
            </form>

            @if(isset($topSellingProducts) && count($topSellingProducts) > 0)
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold">{{ __('admin.top_10_selling_product') }}</h3>
                    <table class="w-full border-collapse border border-gray-300 mt-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">{{ __('admin.rank') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.product_name') }}</th>
                                <th class="border border-gray-300 p-2">{{ __('admin.total_qty_sold') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topSellingProducts as $index => $product)
                            <tr class="hover:bg-gray-100 cursor-pointer">
                                <td class="border border-gray-300 p-2">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 p-2">{{ $product['product_name'] }}</td>
                                <td class="border border-gray-300 p-2">{{ $product['total_quantity'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>