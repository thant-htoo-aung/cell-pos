<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.setting_information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("admin.update_your_setting_information") }}
        </p>
    </header>

    <!-- Language Switcher -->
    <div class="mb-6">
        <x-input-label :value="__('Language')" />
        <div class="flex gap-2 mt-2">
            @foreach(['en', 'th', 'my', 'ja'] as $lang)
            <button
                type="button"
                onclick="window.location.href='{{ route('switch-language', $lang) }}'"
                class="px-4 py-2 text-sm font-medium rounded-md transition-colors duration-200
                        {{ app()->getLocale() === $lang 
                            ? 'bg-indigo-600 text-white hover:bg-indigo-700' 
                            : 'bg-gray-200 text-gray-800 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' }}">
                {{ match($lang) {
                        'en' => 'English',
                        'th' => 'ไทย',
                        'my' => 'မြန်မာ',
                        'ja' => '日本',
                        default => strtoupper($lang)
                    } }}
            </button>
            @endforeach
        </div>
    </div>

    <form method="post" action="{{ route('setting.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="shop_name" :value="__('admin.shop_name')" />
            <x-text-input id="shop_name" name="shop_name" type="text" class="mt-1 block w-full"
                :value="old('shop_name', $setting->shop_name)" required autofocus
                placeholder="{{ __('admin.enter_shop_name') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('admin.email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                :value="old('email', $setting->email)" placeholder="{{ __('admin.enter_email_address') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="shop_ph1" :value="__('admin.shop_ph1')" />
            <x-text-input id="shop_ph1" name="shop_ph1" type="text" class="mt-1 block w-full"
                :value="old('shop_ph1', $setting->shop_ph1)" placeholder="{{ __('admin.enter_primary_phone_number') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_ph1')" />
        </div>

        <div>
            <x-input-label for="shop_ph2" :value="__('admin.shop_ph2')" />
            <x-text-input id="shop_ph2" name="shop_ph2" type="text" class="mt-1 block w-full"
                :value="old('shop_ph2', $setting->shop_ph2)" placeholder="{{ __('admin.enter_secondary_phone_number') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_ph2')" />
        </div>

        <div>
            <x-input-label for="shop_text" :value="__('admin.shop_text')" />
            <x-text-input id="shop_text" name="shop_text" type="text" class="mt-1 block w-full"
                :value="old('shop_text', $setting->shop_text)" placeholder="{{ __('admin.enter_custom_shop_text') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('shop_text')" />
        </div>

        <div>
            <x-input-label for="shop_address" :value="__('admin.shop_address')" />
            <textarea id="shop_address" name="shop_address" rows="4"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                placeholder="{{ __('admin.enter_shop_address') }}">{{ old('shop_address', $setting->shop_address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('shop_address')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('admin.save') }}</x-primary-button>
            <x-redirect-button :route="route('dashboard')">{{ __('admin.back') }}</x-redirect-button>

            @if (session('status') === 'setting-saved')
            <p x-data="{ show: true }" x-show="show" x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.saved') }}</p>
            @endif
        </div>
    </form>

    <div class="mt-8">
        <h3 class="text-lg font-medium text-gray-900">
            {{ __('admin.database_backup') }}
        </h3>

        <div class="mt-4">
            <button id="backupBtn" type="button"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('admin.create_database_backup') }}
            </button>

            <div id="backupStatus" class="mt-2 hidden">
                <div id="backupLoading" class="flex items-center hidden">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('admin.creating_backup') }}</span>
                </div>
                <div id="backupSuccess" class="hidden text-sm text-green-600 dark:text-green-400"></div>
                <div id="backupError" class="hidden text-sm text-red-600 dark:text-red-400"></div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const backupBtn = document.getElementById('backupBtn');
        const backupStatus = document.getElementById('backupStatus');
        const backupLoading = document.getElementById('backupLoading');
        const backupSuccess = document.getElementById('backupSuccess');
        const backupError = document.getElementById('backupError');

        backupBtn.addEventListener('click', function() {
            // Reset status messages
            backupStatus.classList.remove('hidden');
            backupLoading.classList.remove('hidden');
            backupSuccess.classList.add('hidden');
            backupError.classList.add('hidden');

            // Disable button during backup
            backupBtn.disabled = true;
            backupBtn.classList.add('opacity-75', 'cursor-not-allowed');

            // Make AJAX request
            fetch('{{ route("backup.create") }}', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    backupLoading.classList.add('hidden');

                    if (data.success) {
                        backupSuccess.textContent = data.message;
                        backupSuccess.classList.remove('hidden');

                        // Reload the page after 2 seconds
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        throw new Error(data.message || 'Backup failed');
                    }
                })
                .catch(error => {
                    backupLoading.classList.add('hidden');
                    backupError.textContent = error.message;
                    backupError.classList.remove('hidden');
                })
                .finally(() => {
                    backupBtn.disabled = false;
                    backupBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                });
        });
    });
</script>