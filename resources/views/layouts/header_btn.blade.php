@if(Route::currentRouteName() == 'main_category')
<x-primary-button class="mt-2" onclick="window.location='{{ route('main_category.add') }}'">{{ __('admin.add') }}</x-primary-button>
@endif
@if(Route::currentRouteName() == 'sub_category')
<x-primary-button class="mt-2" onclick="window.location='{{ route('sub_category.add') }}'">{{ __('admin.add') }}</x-primary-button>
@endif
@if(Route::currentRouteName() == 'product')
<x-primary-button class="mt-2" onclick="window.location='{{ route('product.add') }}'">{{ __('admin.add') }}</x-primary-button>
<x-secondary-button class="mt-2" onclick="window.location='{{ route('product.import') }}'">{{ __('admin.import_csv') }}</x-secondary-button>
@endif
@if(in_array(Route::currentRouteName(), ['report.daily', 'report.monthly', 'report.yearly', 'report.profit', 'report.inventory', 'report.top_selling']))
    <x-redirect-button class="mt-2" :route="route('report')">{{ __('admin.back') }}</x-redirect-button>
@endif