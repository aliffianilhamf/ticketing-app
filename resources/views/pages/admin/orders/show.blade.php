<x-layouts.admin title="Detail Order #{{ $order->id }}">
    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-semibold text-heading dark:text-white">Detail Order #{{ $order->id }}
                    </h1>
                    <a href="{{ route('admin.orders.index') }}"
                        class="text-body bg-white border border-default-medium hover:bg-neutral-secondary-medium font-medium rounded-md text-sm px-4 py-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600">
                        Kembali
                    </a>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    {{-- Informasi Pembeli --}}
                    <div
                        class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-heading mb-4 dark:text-white">Informasi Pembeli</h2>
                        <dl class="space-y-2 text-sm text-body dark:text-gray-400">
                            <div class="flex justify-between">
                                <dt class="font-medium">Nama:</dt>
                                <dd class="text-heading dark:text-white">{{ $order->user->name }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="font-medium">Email:</dt>
                                <dd class="text-heading dark:text-white">{{ $order->user->email }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="font-medium">Tanggal Order:</dt>
                                <dd class="text-heading dark:text-white">{{ $order->created_at->format('d M Y H:i') }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Ringkasan Tiket --}}
                    <div
                        class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-heading mb-4 dark:text-white">Detail Tiket</h2>
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-body dark:text-gray-400">
                                <thead
                                    class="text-xs uppercase bg-neutral-secondary-medium dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-2">Event</th>
                                        <th scope="col" class="px-4 py-2">Tipe</th>
                                        <th scope="col" class="px-4 py-2 text-right">Qty</th>
                                        <th scope="col" class="px-4 py-2 text-right">Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Gunakan orderDetails agar sesuai dengan Model Order --}}
                                    @foreach ($order->orderDetails as $detail)
                                        <tr class="border-b border-default dark:border-gray-700">
                                            <td class="px-4 py-2 font-medium text-heading dark:text-white">
                                                {{ $detail->tiket->event->judul }}
                                            </td>
                                            <td class="px-4 py-2">{{ $detail->tiket->tipe->nama }}</td>
                                            <td class="px-4 py-2 text-right">{{ $detail->jumlah }}</td>
                                            <td class="px-4 py-2 text-right">Rp
                                                {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-semibold text-heading dark:text-white">
                                        <td colspan="3" class="px-4 py-3 text-right">Total Bayar:</td>
                                        <td class="px-4 py-3 text-right">Rp
                                            {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
