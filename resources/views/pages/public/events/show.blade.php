<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 md:px-6 mt-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Kolom Kiri: Gambar & Deskripsi --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-xl overflow-hidden shadow-lg">
                    <img src="{{ filter_var($event->gambar, FILTER_VALIDATE_URL) ? $event->gambar : asset('storage/' . $event->gambar) }}"
                        alt="{{ $event->judul }}" class="w-full h-[400px] object-cover">
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $event->judul }}</h1>
                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-6">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3v5m8-8v5m-5-3h5a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h5z">
                                </path>
                            </svg>
                            {{ $event->tanggal_waktu->format('d F Y') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $event->tanggal_waktu->format('H:i') }} WIB
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $event->lokasi }}
                        </span>
                    </div>

                    <div class="prose max-w-none text-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi Event</h3>
                        <p class="whitespace-pre-line">{{ $event->deskripsi }}</p>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Pilihan Tiket --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pilih Tiket</h3>

                    @if ($event->tikets->count() > 0)
                        <form action="{{ route('checkout') }}" method="POST" class="space-y-4">
                            @csrf
                            @foreach ($event->tikets as $tiket)
                                <div
                                    class="border rounded-lg p-4 hover:border-blue-500 transition-colors cursor-pointer relative">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $tiket->tipe->nama }}</h4>
                                            <p class="text-sm text-gray-500">Sisa stok: {{ $tiket->stok }}</p>
                                        </div>
                                        <span class="font-bold text-blue-600">
                                            Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
                                        <span class="text-sm text-gray-500">Jumlah</span>
                                        <div class="flex items-center gap-3">
                                            <button type="button" onclick="decrement({{ $tiket->id }})"
                                                class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600">-</button>
                                            <input type="number" name="tickets[{{ $tiket->id }}]"
                                                id="ticket-{{ $tiket->id }}" value="0" min="0"
                                                max="{{ $tiket->stok }}"
                                                class="w-12 text-center border-none p-0 focus:ring-0 text-gray-900 font-medium"
                                                readonly>
                                            <button type="button"
                                                onclick="increment({{ $tiket->id }}, {{ $tiket->stok }})"
                                                class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600">+</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="pt-4 border-t border-gray-100 mt-4">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="font-semibold text-gray-900">Total Bayar</span>
                                    <span class="font-bold text-xl text-blue-600" id="total-price">Rp 0</span>
                                </div>
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                    Beli Tiket Sekarang
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <p class="text-gray-500">Belum ada tiket tersedia untuk event ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        const tickets = @json($event->tikets);

        function updateTotal() {
            let total = 0;
            tickets.forEach(ticket => {
                const qty = parseInt(document.getElementById(`ticket-${ticket.id}`).value) || 0;
                total += qty * ticket.harga;
            });
            document.getElementById('total-price').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        function increment(id, max) {
            const input = document.getElementById(`ticket-${id}`);
            let val = parseInt(input.value);
            if (val < max) {
                input.value = val + 1;
                updateTotal();
            }
        }

        function decrement(id) {
            const input = document.getElementById(`ticket-${id}`);
            let val = parseInt(input.value);
            if (val > 0) {
                input.value = val - 1;
                updateTotal();
            }
        }
    </script>
</x-app-layout>
