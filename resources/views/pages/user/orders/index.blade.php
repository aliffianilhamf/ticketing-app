<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 md:px-6 mt-20">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pemesanan Saya</h1>

        <div class="space-y-6">
            @forelse ($orders as $order)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div
                        class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Order ID: <span
                                    class="font-medium text-gray-900">#{{ $order->id }}</span></p>
                            <p class="text-sm text-gray-500">Tanggal: <span
                                    class="font-medium text-gray-900">{{ $order->created_at->format('d F Y, H:i') }}
                                    WIB</span></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Berhasil
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex flex-col md:flex-row gap-6">
                            {{-- Gambar Event --}}
                            <div class="w-full md:w-48 h-32 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                                @if ($order->event)
                                    <img src="{{ filter_var($order->event->gambar, FILTER_VALIDATE_URL) ? $order->event->gambar : asset('storage/' . $order->event->gambar) }}"
                                        alt="{{ $order->event->judul }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        Event Dihapus
                                    </div>
                                @endif
                            </div>

                            {{-- Detail Event & Tiket --}}
                            <div class="flex-grow">
                                <h3 class="text-lg font-bold text-gray-900 mb-1">
                                    {{ $order->event->judul ?? 'Event Tidak Tersedia' }}
                                </h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    {{ $order->event->lokasi ?? '-' }} |
                                    {{ $order->event ? $order->event->tanggal_waktu->format('d M Y') : '-' }}
                                </p>

                                <div class="space-y-2">
                                    @foreach ($order->orderDetails as $detail)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">
                                                {{ $detail->jumlah }}x
                                                {{ $detail->tiket->tipe->nama ?? 'Tiket Dihapus' }}
                                            </span>
                                            <span class="font-medium text-gray-900">
                                                Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                                    <span class="font-semibold text-gray-900">Total Bayar</span>
                                    <span class="font-bold text-lg text-blue-600">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pesanan</h3>
                    <p class="mt-1 text-sm text-gray-500">Anda belum pernah membeli tiket apapun.</p>
                    <div class="mt-6">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cari Event
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
