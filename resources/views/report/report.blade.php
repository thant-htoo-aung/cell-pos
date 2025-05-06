<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('report.daily') }}">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Daily Report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.monthly') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Monthly Report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.yearly') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Yearly Report') }}
                    </div>
                </div>
            </a>

            @if($auth_user->authority_level != 1)
            <a href="{{ route('report.profit') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Profit Report') }}
                    </div>
                </div>
            </a>
            @endif

            <a href="{{ route('report.inventory') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Inventory Report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.top_selling') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('Top Selling Report') }}
                    </div>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>