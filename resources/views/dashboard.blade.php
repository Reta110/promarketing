<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium">
                        {{ __('Welcome back, :name!', ['name' => Auth::user()->name]) }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('Manage player notes and review activity from here.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a
                    href="{{ route('players.index') }}"
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-transparent hover:border-indigo-200 transition group"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('Players') }}</p>
                                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $playersCount }}</p>
                            </div>
                            <div class="rounded-full bg-indigo-50 p-3 text-indigo-600 group-hover:bg-indigo-100 transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-indigo-600 group-hover:text-indigo-800">
                            {{ __('View all players →') }}
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
