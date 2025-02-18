<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Main Category Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your main category information.") }}
        </p>
    </header>

    <form method="post" action="{{ route('main_category.update', ['main_category_id' => $main_category->main_category_id]) }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="main_category_name" :value="__('Main Category Name')" />
            <x-text-input id="main_category_name" name="main_category_name" type="text" class="mt-1 block w-full" :value="old('main_category_name', $main_category->main_category_name)" required autofocus autocomplete="main_category_name" placeholder="Enter main category" />
            <x-input-error class="mt-2" :messages="$errors->get('main_category_name')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-redirect-button :route="route('main_category')">{{ __('Back') }}</x-redirect-button>

            @if (session('status') === 'main-category-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>