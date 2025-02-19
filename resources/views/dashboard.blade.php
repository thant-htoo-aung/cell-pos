<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Filters -->
            <form method="GET" action="{{ route('dashboard') }}" id="searchForm" class="mb-6">
                <div class="p-2">
                    <!-- Main Category Select -->
                    <div>
                        <x-input-label for="main_category_select" :value="__('Select Main Category')" />
                        <x-select-input name="main_category_id" id="main_category_select" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                            onchange="document.getElementById('searchForm').submit();">
                            <option value="">-- Select Main Category --</option>
                            @foreach($main_categories as $main_category)
                            <option value="{{ $main_category->main_category_id }}" {{ request('main_category_id') == $main_category->main_category_id ? 'selected' : '' }}>
                                {{ $main_category->main_category_name }}
                            </option>
                            @endforeach
                        </x-select-input>
                    </div>

                    <!-- Sub Category Select -->
                    <div class="mt-2">
                        <x-input-label for="sub_category_select" :value="__('Select Sub Category')" />
                        <x-select-input name="sub_category_id" id="sub_category_select" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                            onchange="document.getElementById('searchForm').submit();">
                            <option value="">-- Select Sub Category --</option>
                            @foreach($sub_categories as $sub_category)
                            <option value="{{ $sub_category->sub_category_id }}" {{ request('sub_category_id') == $sub_category->sub_category_id ? 'selected' : '' }}>
                                {{ $sub_category->sub_category_name }}
                            </option>
                            @endforeach
                        </x-select-input>
                    </div>

                    <!-- Search words-->
                    <div class="mt-2">
                        <x-input-label for="search_word" :value="__('Search')" />
                        <x-text-input id="search_word" name="search_word" type="text" class="mt-1 block w-full" placeholder="Search by name or keyword" value="{{ request('search_word') }}" />
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-end mt-2">
                        <x-primary-button class="mt-1">Search</x-primary-button>
                    </div>
                </div>
            </form>

            {{ $filteredProducts->appends(request()->query())->links() }}

            <!-- Program List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-2 mb-2">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="font-medium text-gray-900 uppercase bg-gray-50">
                        <tr>
                            <th scope="row" class="px-6 py-4 w-2/5">
                                Name
                            </th>
                            <th scope="row" class="px-6 py-4">
                                IMEI
                            </th>
                            <th scope="row" class="px-6 py-4">
                                View
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filteredProducts as $product)
                        <tr class="bg-white border-b border-gray-200">
                            <th class="px-6 py-4 font-medium text-gray-900 w-2/5">
                                {{ $product->product_name }}
                            </th>
                            <th class="px-6 py-4 justify-center">
                                {{ $product->product_code }}
                            </th>
                            <th class="px-6 py-4">
                                <a href="{{ route('product.view', ['product_id' => $product->product_id]) }}">
                                    <x-secondary-button>View</x-secondary-button>
                                </a>
                            </th>
                        </tr>
                        @empty
                        <tr class="bg-white border-b border-gray-200">
                            <th class="px-6 py-4">
                                No data found.
                            </th>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $filteredProducts->appends(request()->query())->links() }}

        </div>
    </div>
</x-app-layout>