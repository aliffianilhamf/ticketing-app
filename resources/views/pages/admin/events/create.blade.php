<x-layouts.admin title="Tambah Event Baru">
    {{-- Notification Toast (Error) --}}
    @if ($errors->any())
        <div id="toast-error"
            class="fixed bottom-5 right-5 z-50 flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800 transition-opacity duration-300"
            role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                </svg>
                <span class="sr-only">Error icon</span>
            </div>
            <div class="ml-3 text-sm font-normal">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button"
                class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                data-dismiss-target="#toast-error" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
            </button>
        </div>
    @endif

    <div class="p-4">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <h1 class="text-2xl font-semibold text-heading mb-6 dark:text-white">Tambah Event Baru</h1>

                <div
                    class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700">
                    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data"
                        id="eventForm">
                        @csrf
                        <div class="grid gap-6 mb-6 md:grid-cols-2">

                            {{-- Nama Event --}}
                            <div class="col-span-2">
                                <label for="nama"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Nama
                                    Event</label>
                                <input type="text" name="nama" id="nama"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    placeholder="Contoh: Konser Musik 2025" required>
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
                                        <option value="{{ $category->id }}">{{ $category->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal --}}
                            <div>
                                <label for="tanggal"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Tanggal &
                                    Waktu</label>
                                <input type="datetime-local" name="tanggal" id="tanggal"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    required>
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-span-2">
                                <label for="lokasi"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Lokasi</label>
                                <input type="text" name="lokasi" id="lokasi"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    placeholder="Contoh: Stadion GBK, Jakarta" required>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-span-2">
                                <label for="deskripsi"
                                    class="block mb-2 text-sm font-medium text-heading dark:text-white">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" rows="4"
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    placeholder="Deskripsi lengkap event..." required></textarea>
                            </div>

                            {{-- Gambar --}}
                            <div class="col-span-2">
                                <label class="block mb-2 text-sm font-medium text-heading dark:text-white"
                                    for="gambar">Upload Gambar
                                    Banner</label>
                                <input
                                    class="block w-full text-sm text-body border border-default-medium rounded-md cursor-pointer bg-neutral-secondary-medium focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                    id="gambar" name="gambar" type="file" accept="image/*" required>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX.
                                    2MB).</p>

                                <!-- Preview Gambar -->
                                <div id="imagePreview" class="hidden mt-4">
                                    <label class="block mb-2 text-sm font-medium text-heading dark:text-white">Preview
                                        Gambar</label>
                                    <div
                                        class="max-w-sm rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600">
                                        <img id="previewImg" src="" alt="Preview"
                                            class="w-full h-auto object-cover">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700">Simpan
                                Event</button>
                            <a href="{{ route('admin.events.index') }}"
                                class="text-body bg-button-secondary hover:bg-button-secondary-hover font-medium rounded-md text-sm w-full sm:w-auto px-5 py-2.5 text-center border border-default-medium dark:text-white dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk Preview Gambar & Auto Hide Toast -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Preview Image Logic
            const form = document.getElementById('eventForm');
            const fileInput = document.getElementById('gambar');
            const imagePreview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');

            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewImg.src = e.target.result;
                            imagePreview.classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    } else {
                        imagePreview.classList.add('hidden');
                        previewImg.src = '';
                    }
                });
            }

            // Reset Form Logic (Optional)
            if (form) {
                form.addEventListener('reset', function() {
                    imagePreview.classList.add('hidden');
                    previewImg.src = '';
                });
            }

            // Auto Hide Toast Logic
            const toasts = document.querySelectorAll('[role="alert"]');
            toasts.forEach(toast => {
                // Kecualikan jika user hover (optional) - tapi requirement hanya timeout
                setTimeout(() => {
                    // Efek fade out sederhana
                    toast.classList.add('opacity-0');
                    setTimeout(() => {
                        toast.remove();
                    }, 500); // Tunggu transisi selesai sebelum remove
                }, 5000); // 5 Detik
            });
        });
    </script>
</x-layouts.admin>
