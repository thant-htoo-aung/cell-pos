<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.import_products') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-2 mb-2">
                <div class="p-6 text-gray-900 flex justify-between items-center border-b border-gray-200">
                    @if(session('import_results'))
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                        <h4 class="font-medium text-blue-800 mb-2">{{ __('admin.import_results') }}</h4>
                        <ul class="space-y-1">
                            <li>{{ __('admin.total_rows') }}: {{ session('import_results.total') }}</li>
                            <li>{{ __('admin.new_products') }}: {{ session('import_results.created') }}</li>
                            <li>{{ __('admin.updated_products') }}: {{ session('import_results.updated') }}</li>
                            <li>{{ __('admin.skipped_rows') }}: {{ session('import_results.skipped') }}</li>
                        </ul>

                        @if(!empty(session('import_results.errors')))
                        <h5 class="font-medium text-blue-800 mt-4 mb-2">{{ __('admin.errors') }}:</h5>
                        <ul class="space-y-1">
                            @foreach(session('import_results.errors') as $row => $errors)
                            <li class="text-red-600">{{ __('admin.row') }} {{ $row }}: {{ implode(', ', $errors) }}</li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('product.import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div class="form-group">
                                    <label for="csv_file" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.csv_file') }}</label>
                                    <input id="csv_file" name="csv_file" type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ __('admin.upload_csv_instructions') }}
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        <a href="{{ route('product.import.template0') }}" class="text-blue-600 hover:text-blue-800">
                                            {{ __('admin.download_template0') }}
                                        </a>
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        <a href="{{ route('product.import.template1') }}" class="text-blue-600 hover:text-blue-800">
                                            {{ __('admin.download_template1') }}
                                        </a>
                                    </p>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <x-primary-button type="submit">
                                        {{ __('admin.import') }}
                                    </x-primary-button>
                                    <a href="{{ route('product') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('admin.cancel') }}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>