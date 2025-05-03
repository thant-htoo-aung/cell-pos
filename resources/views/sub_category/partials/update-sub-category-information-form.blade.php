<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Sub Category Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your sub category information.") }}
        </p>
    </header>

    <form method="post" action="{{ route('sub_category.update', ['sub_category_id' => $sub_category->sub_category_id]) }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="main_category_id" :value="__('Select Main Category')" />
            <x-select-input id="main_category_id" name="main_category_id">
                <option value="" selected>------</option>
                @foreach($main_categories as $main_category)
                    <option value="{{ $main_category->main_category_id }}" {{ $sub_category->main_category_id  == $main_category->main_category_id ? 'selected' : '' }}>{{ $main_category->main_category_name }}</option>
                @endforeach
            </x-select-input>
        </div>

        <div>
            <x-input-label for="sub_category_name" :value="__('Sub Category Name')" />
            <x-text-input id="sub_category_name" name="sub_category_name" type="text" class="mt-1 block w-full" :value="old('sub_category_name', $sub_category->sub_category_name)" required autofocus autocomplete="sub_category_name" placeholder="Enter sub category" />
            <x-input-error class="mt-2" :messages="$errors->get('sub_category_name')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-redirect-button :route="route('sub_category')">{{ __('Back') }}</x-redirect-button>

            @if (session('status') === 'sub-category-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>