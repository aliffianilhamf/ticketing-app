@extends('layouts.admin')

@section('content')
    <x-sidebar></x-sidebar>

    <div class="p-4 sm:ml-64 min-h-screen flex flex-col">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold text-heading">Manajemen Tiket</h1>
                        <p class="text-sm text-body mt-1">Event: <span
                                class="font-medium text-heading">{{ $event->judul }}</span></p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('admin.events.index') }}"
                            class="text-body bg-white border border-default-medium hover:bg-neutral-secondary-medium font-medium rounded-md text-sm px-4 py-2.5 focus:outline-none">
                            Kembali ke Event
                        </a>
                        <button data-modal-target="add-ticket-modal" data-modal-toggle="add-ticket-modal"
                            class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm px-4 py-2.5 focus:outline-none">
                            Tambah Tiket
                        </button>
                    </div>
                </div>

                <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-md border border-default">
                    <table class="w-full text-sm text-left rtl:text-right text-body">
                        <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">No.</th>
                                <th scope="col" class="px-6 py-3 font-medium">Tipe Tiket</th>
                                <th scope="col" class="px-6 py-3 font-medium">Harga</th>
                                <th scope="col" class="px-6 py-3 font-medium">Stok</th>
                                <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tickets as $index => $ticket)
                                <tr
                                    class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-medium text-heading">{{ $ticket->tipe }}</td>
                                    <td class="px-6 py-4">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">{{ $ticket->stok }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center items-center gap-2">
                                            {{-- Tombol Edit --}}
                                            <button data-modal-target="edit-ticket-modal-{{ $ticket->id }}"
                                                data-modal-toggle="edit-ticket-modal-{{ $ticket->id }}"
                                                class="text-white bg-orange-500 hover:bg-orange-600 font-medium rounded-md text-sm px-3 py-2">
                                                Edit
                                            </button>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus tiket ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-white bg-red-500 hover:bg-red-600 font-medium rounded-md text-sm px-3 py-2">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Modal Edit Tiket --}}
                                        <div id="edit-ticket-modal-{{ $ticket->id }}" tabindex="-1" aria-hidden="true"
                                            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                            <div class="relative p-4 w-full max-w-md max-h-full">
                                                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                                    <div
                                                        class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                                            Edit Tiket
                                                        </h3>
                                                        <button type="button"
                                                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                                            data-modal-toggle="edit-ticket-modal-{{ $ticket->id }}">
                                                            <svg class="w-3 h-3" aria-hidden="true"
                                                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 14 14">
                                                                <path stroke="currentColor" stroke-linecap="round"
                                                                    stroke-linejoin="round" stroke-width="2"
                                                                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                            </svg>
                                                            <span class="sr-only">Close modal</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('admin.tickets.update', $ticket->id) }}"
                                                        method="POST" class="p-4 md:p-5">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="grid gap-4 mb-4 grid-cols-2">
                                                            <div class="col-span-2">
                                                                <label for="tipe"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipe
                                                                    Tiket</label>
                                                                <input type="text" name="tipe" id="tipe"
                                                                    value="{{ $ticket->tipe }}"
                                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                                    required>
                                                            </div>
                                                            <div class="col-span-2 sm:col-span-1">
                                                                <label for="harga"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Harga</label>
                                                                <input type="number" name="harga" id="harga"
                                                                    value="{{ $ticket->harga }}"
                                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                                    required>
                                                            </div>
                                                            <div class="col-span-2 sm:col-span-1">
                                                                <label for="stok"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stok</label>
                                                                <input type="number" name="stok" id="stok"
                                                                    value="{{ $ticket->stok }}"
                                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <button type="submit"
                                                            class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                                            Simpan Perubahan
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center">Belum ada tiket untuk event ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <x-admin-footer class="mt-auto"></x-admin-footer>
    </div>

    <!-- Modal Tambah Tiket -->
    <div id="add-ticket-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Tambah Tiket Baru
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="add-ticket-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form action="{{ route('admin.events.tickets.store', $event->id) }}" method="POST" class="p-4 md:p-5">
                    @csrf
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2">
                            <label for="tipe"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipe Tiket</label>
                            <input type="text" name="tipe" id="tipe"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                placeholder="Contoh: VIP, Regular" required>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label for="harga"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Harga</label>
                            <input type="number" name="harga" id="harga"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                placeholder="0" required>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label for="stok"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stok</label>
                            <input type="number" name="stok" id="stok"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                placeholder="100" required>
                        </div>
                    </div>
                    <button type="submit"
                        class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Tambah Tiket
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
