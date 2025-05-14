<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl primary-font-color leading-tight">
            {{ __('admin.report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('report.daily') }}">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.daily_report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.monthly') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.monthly_report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.yearly') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.yearly_report') }}
                    </div>
                </div>
            </a>

            @if($auth_user->authority_level != 1)
            <a href="{{ route('report.profit') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.profit_report') }}
                    </div>
                </div>
            </a>
            @endif

            <a href="{{ route('report.inventory') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.inventory_report') }}
                    </div>
                </div>
            </a>

            <a href="{{ route('report.top_selling') }}">
                <div class="mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg ring-1 ring-white/[0.05] transition duration-300 hover:ring-black/20">
                    <div class="p-6">
                        {{ __('admin.top_selling_report') }}
                    </div>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>