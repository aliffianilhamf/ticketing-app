@extends('layouts.admin')

@section('content')
    <x-sidebar></x-sidebar>

    <div class="p-4 sm:ml-64 min-h-screen flex flex-col">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <h1 class="text-2xl font-semibold text-heading mb-6">Tambah Event Baru</h1>

                <div class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6">
                    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid gap-6 mb-6 md:grid-cols-2">

                            {{-- Nama Event --}}
                            <div class="col-span-2">
                                <label for="nama" class="block mb-2 text-sm font-medium text-heading">Nama Event</label>
                                <input type="text" name="nama" id="nama"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5"
                                    placeholder="Contoh: Konser Musik 2025" required>
                            </div>

                            {{-- Kategori --}}
                            <div>
                                <label for="kategori_id"
                                    class="block mb-2 text-sm font-medium text-heading">Kategori</label>
                                <select name="kategori_id" id="kategori_id"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5"
                                    required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal --}}
                            <div>
                                <label for="tanggal" class="block mb-2 text-sm font-medium text-heading">Tanggal &
                                    Waktu</label>
                                <input type="datetime-local" name="tanggal" id="tanggal"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5"
                                    required>
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-span-2">
                                <label for="lokasi" class="block mb-2 text-sm font-medium text-heading">Lokasi</label>
                                <input type="text" name="lokasi" id="lokasi"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5"
                                    placeholder="Contoh: Stadion GBK, Jakarta" required>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-span-2">
                                <label for="deskripsi" class="block mb-2 text-sm font-medium text-heading">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" rows="4"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5"
                                    placeholder="Deskripsi lengkap event..." required></textarea>
                            </div>

                            {{-- Gambar --}}
                            <div class="col-span-2">
                                <label class="block mb-2 text-sm font-medium text-heading" for="gambar">Upload Gambar
                                    Banner</label>
                                <input
                                    class="block w-full text-sm text-body border border-default-medium rounded-md cursor-pointer bg-neutral-secondary-medium focus:outline-none"
                                    id="gambar" name="gambar" type="file" accept="image/*" required>
                                <p class="mt-1 text-sm text-gray-500">SVG, PNG, JPG or GIF (MAX. 2MB).</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center">Simpan
                                Event</button>
                            <a href="{{ route('admin.events.index') }}"
                                class="text-body bg-button-secondary hover:bg-button-secondary-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center border border-default-medium">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <x-admin-footer class="mt-auto"></x-admin-footer>
    </div>
@endsection
