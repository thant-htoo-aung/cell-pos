<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ $product->product_name }} Information
        </h2>
        <x-redirect-button :route="route('dashboard')" class="mt-2">{{ __('Back') }}</x-redirect-button>
    </header>
    <div class="relative overflow-y-auto mt-6">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <tbody>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100 w-40">
                        Name
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_name }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Code
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_code }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Brand
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_brand }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Model
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_model }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Color
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_color }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Ram
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_ram }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Rom
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_rom }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Price
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_price }}
                    </td>
                </tr>
                <tr class="bg-white border-b border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 bg-gray-100">
                        Quantity
                    </th>
                    <td class="px-6 py-4">
                        {{ $product->product_qty }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>