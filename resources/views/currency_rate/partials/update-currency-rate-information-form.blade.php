<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.currecny_rate_information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("admin.update_your_currency_rate_information") }}
        </p>
    </header>

    <form method="post" action="{{ route('currency_rate.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="thb_rate" :value="__('admin.thb_rate')" />
            <x-text-input id="thb_rate" name="thb_rate" type="number" class="mt-1 block w-full" :value="old('thb_rate', $currency_rate->thb_rate)"  required autofocus autocomplete="thb_rate" placeholder="{{ __('admin.enter_thb_rate') }}" readonly/>
            <x-input-error class="mt-2" :messages="$errors->get('thb_rate')" />
        </div>

        <div>
            <x-input-label for="mmk_rate" :value="__('admin.mmk_rate')" />
            <x-text-input id="mmk_rate" name="mmk_rate" type="number" class="mt-1 block w-full" :value="old('mmk_rate', $currency_rate->mmk_rate)"  required autofocus autocomplete="mmk_rate" placeholder="{{ __('admin.enter_mmk_rate') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('mmk_rate')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('admin.save') }}</x-primary-button>
            <x-redirect-button :route="route('dashboard')">{{ __('admin.back') }}</x-redirect-button>

            @if (session('status') === 'currency-rate-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.saved') }}</p>
            @endif
        </div>
    </form>
</section>