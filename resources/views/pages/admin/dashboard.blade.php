<x-layouts.admin title="Dashboard Admin">
    <div class="p-4">
        <h1 class="text-3xl font-semibold mb-6 dark:text-white">Dashboard Admin</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">

            <!-- Total Event Card -->
            <div
                class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Total Event</h5>
                <p class="font-normal text-4xl text-gray-700 dark:text-gray-400">{{ $totalEvents ?? 0 }}</p>
            </div>

            <!-- Kategori Card -->
            <div
                class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Kategori</h5>
                <p class="font-normal text-4xl text-gray-700 dark:text-gray-400">{{ $totalCategories ?? 0 }}</p>
            </div>

            <!-- Total Transaksi Card -->
            <div
                class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Total Transaksi</h5>
                <p class="font-normal text-4xl text-gray-700 dark:text-gray-400">{{ $totalOrders ?? 0 }}</p>
            </div>

        </div>
    </div>
</x-layouts.admin>
