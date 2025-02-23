@if(Route::currentRouteName() == 'main_category')
<x-primary-button class="mt-2" onclick="window.location='{{ route('main_category.add') }}'">Add</x-primary-button>
@endif
@if(Route::currentRouteName() == 'sub_category')
<x-primary-button class="mt-2" onclick="window.location='{{ route('sub_category.add') }}'">Add</x-primary-button>
@endif
@if(Route::currentRouteName() == 'product')
<x-primary-button class="mt-2" onclick="window.location='{{ route('product.add') }}'">Add</x-primary-button>
@endif
@if(Route::currentRouteName() == 'report.profit')
<x-redirect-button class="mt-2" :route="route('report')">{{ __('Back') }}</x-redirect-button>
@endif
@if(Route::currentRouteName() == 'report.inventory')
<x-redirect-button class="mt-2" :route="route('report')">{{ __('Back') }}</x-redirect-button>
@endif
@if(Route::currentRouteName() == 'report.top_selling')
<x-redirect-button class="mt-2" :route="route('report')">{{ __('Back') }}</x-redirect-button>
@endif