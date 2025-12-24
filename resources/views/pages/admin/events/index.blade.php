@extends('layouts.admin')

@section('content')
    <x-sidebar></x-sidebar>

    <div class="p-4 sm:ml-64 min-h-screen flex flex-col">
        <div class="flex-grow">
            <div class="p-4 mt-10 flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-heading">Manajemen Event</h1>
                <a href="{{ route('admin.events.create') }}"
                    class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm px-4 py-2.5 focus:outline-none">
                    Tambah Event
                </a>
            </div>

            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-md border border-default">
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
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
                            <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                <td class="px-6 py-4">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}"
                                        class="w-16 h-16 object-cover rounded-md">
                                </td>
                                <td class="px-6 py-4 font-medium text-heading">{{ $event->judul }}</td>
                                <td class="px-6 py-4">{{ $event->kategori->nama }}</td>
                                <td class="px-6 py-4">
                                    {{ $event->tanggal_waktu ? $event->tanggal_waktu->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4">{{ $event->lokasi }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center items-center gap-2">
                                        {{-- Tombol Kelola Tiket --}}
                                        <a href="{{ route('admin.events.tickets.index', $event->id) }}"
                                            class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-md text-sm px-3 py-2">
                                            Tiket
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.events.edit', $event->id) }}"
                                            class="text-white bg-orange-500 hover:bg-orange-600 font-medium rounded-md text-sm px-3 py-2">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus event ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-white bg-red-500 hover:bg-red-600 font-medium rounded-md text-sm px-3 py-2">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center">Belum ada data event.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <x-admin-footer class="mt-auto"></x-admin-footer>
    </div>
@endsection
