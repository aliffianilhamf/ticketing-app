<x-layouts.admin title="Manajemen Event">
    {{-- Notification Toast (Success) --}}
    @if (session('success'))
        <div id="toast-success"
            class="fixed bottom-5 right-5 z-50 flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800 transition-opacity duration-300"
            role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                </svg>
                <span class="sr-only">Check icon</span>
            </div>
            <div class="ml-3 text-sm font-normal">{{ session('success') }}</div>
            <button type="button"
                class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                data-dismiss-target="#toast-success" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
            </button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-success');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 5000);
        </script>
    @endif

    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10 flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-heading dark:text-white">Manajemen Event</h1>
                <a href="{{ route('admin.events.create') }}"
                    class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm px-4 py-2.5 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700">
                    Tambah Event
                </a>
            </div>

            <div
                class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-md border border-default dark:bg-gray-800 dark:border-gray-700">
                <table class="w-full text-sm text-left rtl:text-right text-body dark:text-gray-400">
                    <thead
                        class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium dark:bg-gray-700 dark:text-gray-400 dark:border-gray-600">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">No.</th>
                            <th scope="col" class="px-6 py-3 font-medium">Gambar</th>
                            <th scope="col" class="px-6 py-3 font-medium">Nama Event</th>
                            <th scope="col" class="px-6 py-3 font-medium">Kategori</th>
                            <th scope="col" class="px-6 py-3 font-medium">Tanggal</th>
                            <th scope="col" class="px-6 py-3 font-medium">Lokasi</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $index => $event)
                            <tr
                                class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-600">
                                <td class="px-6 py-4">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}"
                                        class="w-16 h-16 object-cover rounded-md">
                                </td>
                                <td class="px-6 py-4 font-medium text-heading dark:text-white">{{ $event->judul }}</td>
                                <td class="px-6 py-4">{{ $event->kategori->nama }}</td>
                                <td class="px-6 py-4">
                                    {{ $event->tanggal_waktu ? $event->tanggal_waktu->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4">{{ $event->lokasi }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center items-center gap-2">
                                        {{-- Tombol Kelola Tiket --}}
                                        <a href="{{ route('admin.events.tikets.index', $event->id) }}"
                                            class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-md text-sm px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
                                            Tiket
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.events.edit', $event->id) }}"
                                            class="text-white bg-orange-500 hover:bg-orange-600 font-medium rounded-md text-sm px-3 py-2 dark:bg-orange-600 dark:hover:bg-orange-700">
                                            Edit
                                        </a>

                                        {{-- Tombol Detail --}}
                                        <a href="{{ route('admin.events.show', $event->id) }}"
                                            class="text-white bg-gray-500 hover:bg-gray-600 font-medium rounded-md text-sm px-3 py-2 dark:bg-gray-600 dark:hover:bg-gray-700">
                                            Detail
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus event ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-white bg-red-500 hover:bg-red-600 font-medium rounded-md text-sm px-3 py-2 dark:bg-red-600 dark:hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="dark:bg-gray-800">
                                <td colspan="7" class="px-6 py-4 text-center dark:text-gray-400">Belum ada data
                                    event.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
