<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.main_category') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{ $main_categories->links() }}

            <div x-data="{ selectedMainCategory: null }" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-2 mb-2">
                @forelse($main_categories as $main_category)
                <div class="p-6 text-gray-900 flex justify-between items-center border-b border-gray-200">
                    <div class="w-50">
                        {{$main_category->main_category_id}} - {{$main_category->main_category_name}}
                    </div>
                    <div>
                        <a href="{{ route('main_category.edit', ['main_category_id' => $main_category->main_category_id]) }}">
                            <x-primary-button>{{ __('admin.edit') }}</x-primary-button>
                        </a>
                        <x-danger-button x-on:click.prevent="selectedMainCategory = {{ json_encode($main_category) }}; $dispatch('open-modal', 'confirm-main-category-deletion');">
                            {{ __('admin.delete') }}
                        </x-danger-button>
                    </div>
                </div>
                @empty
                <div class="p-6 text-gray-500">
                    {{ __('admin.empty_main_category') }}
                </div>
                @endforelse

                <x-modal name="confirm-main-category-deletion" :show="$errors->mainCategoryDeletion->isNotEmpty()" focusable>
                    <form method="post" x-bind:action="'{{ route('main_category.destroy', '') }}/' + selectedMainCategory?.main_category_id" class="p-6">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('admin.want_to_delete') }}
                            <span x-text="selectedMainCategory?.main_category_name"></span>?
                        </h2>

                        <div class="mt-6 flex justify-end">
                            <x-secondary-button x-on:click="$dispatch('close')">
                                {{ __('admin.cancel') }}
                            </x-secondary-button>

                            <x-danger-button class="ms-3">
                                {{ __('admin.delete_main_category') }}
                            </x-danger-button>
                        </div>
                    </form>
                </x-modal>
            </div>

            {{ $main_categories->links() }}

        </div>
    </div>
</x-app-layout>