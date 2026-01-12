<x-layouts.admin title="Detail Event">
    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-semibold text-heading dark:text-white">Detail Event</h1>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.events.index') }}"
                            class="text-body bg-button-secondary hover:bg-button-secondary-hover font-medium rounded-md text-sm px-4 py-2.5 border border-default-medium dark:text-white dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600">
                            Kembali
                        </a>
                        <a href="{{ route('admin.events.edit', $event->id) }}"
                            class="text-white bg-orange-500 hover:bg-orange-600 font-medium rounded-md text-sm px-4 py-2.5 dark:bg-orange-600 dark:hover:bg-orange-700">
                            Edit
                        </a>
                    </div>
                </div>

                <div
                    class="bg-neutral-primary-soft border border-default rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 overflow-hidden">
                    {{-- Banner Gambar --}}
                    @if ($event->gambar)
                        <div class="w-full h-64 md:h-80 overflow-hidden bg-gray-100 relative group">
                            <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}"
                                class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="p-6 grid gap-6 md:grid-cols-3">
                        {{-- Kolom Kiri: Info Utama --}}
                        <div class="md:col-span-2 space-y-6">
                            <div>
                                <h2 class="text-3xl font-bold text-heading dark:text-white mb-2">{{ $event->judul }}
                                </h2>
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                    {{ $event->kategori->nama }}
                                </span>
                            </div>

                            <div class="prose dark:prose-invert max-w-none text-body dark:text-gray-300">
                                <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
                                <p class="whitespace-pre-line">{{ $event->deskripsi }}</p>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Detail Sidebar --}}
                        <div
                            class="bg-gray-50 p-6 rounded-lg border border-default-medium dark:bg-gray-700 dark:border-gray-600 h-fit">
                            <h3 class="font-semibold text-lg mb-4 text-heading dark:text-white">Informasi Acara</h3>

                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-1 dark:text-gray-300" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal & Waktu
                                        </p>
                                        <p class="text-heading font-medium dark:text-white">
                                            {{ $event->tanggal_waktu ? $event->tanggal_waktu->format('l, d F Y') : '-' }}
                                        </p>
                                        <p class="text-body text-sm dark:text-gray-300">
                                            {{ $event->tanggal_waktu ? $event->tanggal_waktu->format('H:i') . ' WIB' : '-' }}
                                        </p>
                                    </div>
                                </li>

                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-1 dark:text-gray-300" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Lokasi</p>
                                        <p class="text-heading font-medium dark:text-white">{{ $event->lokasi }}</p>
                                    </div>
                                </li>

                                <li class="pt-4 border-t border-gray-200 dark:border-gray-600">
                                    <p class="text-sm font-medium text-gray-500 mb-2 dark:text-gray-400">Statistik Tiket
                                    </p>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-body dark:text-gray-300">Jenis Tiket:</span>
                                        <span
                                            class="font-medium text-heading dark:text-white">{{ $event->tikets->count() }}
                                            Jenis</span>
                                    </div>
                                    <div class="flex items-center justify-between text-sm mt-1">
                                        <span class="text-body dark:text-gray-300">Total Kuota:</span>
                                        <span
                                            class="font-medium text-heading dark:text-white">{{ $event->tikets->sum('kuota') }}</span>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('admin.events.tikets.index', $event->id) }}"
                                            class="block w-full text-center text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2 transition-colors">
                                            Kelola Tiket
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
