<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Currency Rate Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your currency rate information.") }}
        </p>
    </header>

    <form method="post" action="{{ route('currency_rate.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="thb_rate" :value="__('THB Rate')" />
            <x-text-input id="thb_rate" name="thb_rate" type="number" class="mt-1 block w-full" :value="old('thb_rate', $currency_rate->thb_rate)"  required autofocus autocomplete="thb_rate" placeholder="Enter THB Rate" readonly/>
            <x-input-error class="mt-2" :messages="$errors->get('thb_rate')" />
        </div>

        <div>
            <x-input-label for="mmk_rate" :value="__('MMK Rate')" />
            <x-text-input id="mmk_rate" name="mmk_rate" type="number" class="mt-1 block w-full" :value="old('mmk_rate', $currency_rate->mmk_rate)"  required autofocus autocomplete="mmk_rate" placeholder="Enter MMK Rate" />
            <x-input-error class="mt-2" :messages="$errors->get('mmk_rate')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-redirect-button :route="route('dashboard')">{{ __('Back') }}</x-redirect-button>

            @if (session('status') === 'currency-rate-saved')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>