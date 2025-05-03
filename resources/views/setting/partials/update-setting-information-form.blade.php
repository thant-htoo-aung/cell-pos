<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Setting Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update setting information.") }}
        </p>
    </header>

    <form method="post" action="{{ route('setting.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="shop_name" :value="__('Shop Name')" />
            <x-text-input id="shop_name" name="shop_name" type="text" class="mt-1 block w-full"
                :value="old('shop_name', $setting->shop_name)" required autofocus
                placeholder="Enter Shop Name" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                :value="old('email', $setting->email)" placeholder="Enter Email Address" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="shop_ph1" :value="__('Shop Phone 1')" />
            <x-text-input id="shop_ph1" name="shop_ph1" type="text" class="mt-1 block w-full"
                :value="old('shop_ph1', $setting->shop_ph1)" placeholder="Enter Primary Phone Number" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_ph1')" />
        </div>

        <div>
            <x-input-label for="shop_ph2" :value="__('Shop Phone 2')" />
            <x-text-input id="shop_ph2" name="shop_ph2" type="text" class="mt-1 block w-full"
                :value="old('shop_ph2', $setting->shop_ph2)" placeholder="Enter Secondary Phone Number" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_ph2')" />
        </div>

        <div>
            <x-input-label for="shop_text" :value="__('Shop Text')" />
            <x-text-input id="shop_text" name="shop_text" type="text" class="mt-1 block w-full"
                :value="old('shop_text', $setting->shop_text)" placeholder="Enter Custom Shop Text" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_text')" />
        </div>

        <div>
            <x-input-label for="shop_address" :value="__('Shop Address')" />
            <textarea id="shop_address" name="shop_address" rows="4"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                placeholder="Enter Shop Address">{{ old('shop_address', $setting->shop_address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('shop_address')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-redirect-button :route="route('dashboard')">{{ __('Back') }}</x-redirect-button>

            @if (session('status') === 'setting-saved')
            <p x-data="{ show: true }" x-show="show" x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>