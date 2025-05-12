<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.sub_category_information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("admin.update_your_sub_category_information") }}
        </p>
    </header>

    <form method="post" action="{{ route('sub_category.update', ['sub_category_id' => $sub_category->sub_category_id]) }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="main_category_id" :value="__('admin.select_main_category')" />
            <x-select-input id="main_category_id" name="main_category_id">
                <option value="" selected>------</option>
                @foreach($main_categories as $main_category)
                    <option value="{{ $main_category->main_category_id }}" {{ $sub_category->main_category_id  == $main_category->main_category_id ? 'selected' : '' }}>{{ $main_category->main_category_name }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div>
            <x-input-label for="sub_category_name" :value="__('admin.sub_category_name')" />
            <x-text-input id="sub_category_name" name="sub_category_name" type="text" class="mt-1 block w-full" :value="old('sub_category_name', $sub_category->sub_category_name)" required autofocus autocomplete="sub_category_name" placeholder="{{ __('admin.enter_sub_category_name') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('sub_category_name')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('admin.save') }}</x-primary-button>
            <x-redirect-button :route="route('sub_category')">{{ __('admin.back') }}</x-redirect-button>

            @if (session('status') === 'sub-category-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.saved') }}</p>
            @endif
        </div>
    </form>
</section>