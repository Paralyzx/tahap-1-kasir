<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6">
            
            <div class="grid  md:grid-cols-3 gap-6">
                
                <!-- Card Kategori -->
                <div class="dark:bg-gray-800 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold  dark:text-gray-200">
                            Kategori
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $categoryCount }}
                        </span>
                    </div>
                </div>

                <!-- Card Item -->
                <div class="dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold  dark:text-gray-200">
                            Item
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $itemCount }}
                        </span>
                    </div>
                </div>

                <!-- Card Transaksi -->
                <div class= "dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold  dark:text-gray-200">
                            Transaksi
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $transactionCount }}
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>