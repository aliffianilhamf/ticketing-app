<x-layouts.admin title="Riwayat Pembelian">
    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-heading dark:text-white">Riwayat Pembelian</h1>
                </div>

                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-md border border-default dark:bg-gray-800 dark:border-gray-700">
                    <table class="w-full text-sm text-left rtl:text-right text-body dark:text-gray-400">
                        <thead
                            class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium dark:bg-gray-700 dark:text-gray-400 dark:border-gray-600">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">No. Order</th>
                                <th scope="col" class="px-6 py-3 font-medium">Pembeli</th>
                                <th scope="col" class="px-6 py-3 font-medium">Tanggal</th>
                                <th scope="col" class="px-6 py-3 font-medium">Total Harga</th>
                                {{-- <th scope="col" class="px-6 py-3 font-medium">Status</th> --}}
                                <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr
                                    class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 font-medium text-heading dark:text-white">#{{ $order->id }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-base font-semibold text-heading dark:text-white">
                                            {{ $order->user->name }}</div>
                                        <div class="font-normal text-body dark:text-gray-400">{{ $order->user->email }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    {{-- <td class="px-6 py-4">
                                        @if ($order->status == 'paid')
                                            <span
                                                class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Paid</span>
                                        @elseif($order->status == 'pending')
                                            <span
                                                class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">Pending</span>
                                        @else
                                            <span
                                                class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td> --}}
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-md text-sm px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="dark:bg-gray-800">
                                    <td colspan="6" class="px-6 py-4 text-center dark:text-gray-400">Belum ada
                                        riwayat pembelian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
