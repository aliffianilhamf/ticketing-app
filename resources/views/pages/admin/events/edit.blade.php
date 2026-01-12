<x-layouts.admin title="Edit Event">
    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <h1 class="text-2xl font-semibold text-heading mb-6 dark:text-white">Edit Event</h1>

                <div
                    class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700">
                    <form action="{{ route('admin.events.update', $event->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-6 mb-6 md:grid-cols-2">

                            {{-- Nama Event --}}
                            <div class="col-span-2">
                                <label for="nama"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Nama
                                    Event</label>
                                <input type="text" name="nama" id="nama"
                                    value="{{ old('nama', $event->judul) }}"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>
                            </div>

                            {{-- Kategori --}}
                            <div>
                                <label for="kategori_id"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Kategori</label>
                                <select name="kategori_id" id="kategori_id"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $event->kategori_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal --}}
                            <div>
                                <label for="tanggal"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Tanggal &
                                    Waktu</label>
                                <input type="datetime-local" name="tanggal" id="tanggal"
                                    value="{{ old('tanggal', $event->tanggal_waktu ? $event->tanggal_waktu->format('Y-m-d\TH:i') : '') }}"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-span-2">
                                <label for="lokasi"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Lokasi</label>
                                <input type="text" name="lokasi" id="lokasi"
                                    value="{{ old('lokasi', $event->lokasi) }}"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-span-2">
                                <label for="deskripsi"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" rows="4"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                            </div>

                            {{-- Gambar --}}
                            <div class="col-span-2">
                                <label class="block mb-2 text-sm font-medium text-heading dark:text-white"
                                    for="gambar">Upload Gambar
                                    Banner (Opsional)</label>
                                <input
                                    class="block w-full text-sm text-body border border-default-medium rounded-md cursor-pointer bg-neutral-secondary-medium focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    id="gambar" name="gambar" type="file" accept="image/*">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Biarkan kosong jika tidak ingin
                                    mengganti gambar.</p>

                                @if ($event->gambar)
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 mb-1 dark:text-gray-400">Gambar Saat Ini:</p>
                                        <img src="{{ asset('storage/' . $event->gambar) }}" alt="Current Image"
                                            class="h-32 rounded-md object-cover">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700">Update
                                Event</button>
                            <a href="{{ route('admin.events.index') }}"
                                class="text-body bg-button-secondary hover:bg-button-secondary-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center border border-default-medium dark:text-white dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
