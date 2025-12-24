@props(['categories'])

<table class="w-full text-sm text-left rtl:text-right text-body">
    <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
        <tr>
            <th scope="col" class="px-6 py-3 font-medium">
                No.
            </th>
            <th scope="col" class="px-6 py-3 font-medium">
                Kategori
            </th>

            <th scope="col" class="px-6 py-3 font-medium text-center">
                Aksi
            </th>
        </tr>
    </thead>
    <tbody>
        @forelse ($categories as $index => $category)
            <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                <td class="px-6 py-4">
                    {{ $index + 1 }}
                </td>
                <td class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $category->nama }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex justify-center items-center gap-2">
                        {{-- Tombol Edit (Bisa pakai modal lain atau halaman edit) --}}
                        <button type="button" data-modal-target="edit-modal-{{ $category->id }}"
                            data-modal-toggle="edit-modal-{{ $category->id }}"
                            class="text-white bg-orange-500 hover:bg-orange-600 focus:ring-4 focus:ring-orange-300 font-medium rounded-md text-sm px-4 py-2 focus:outline-none transition-colors">
                            Edit
                        </button>

                        {{-- Tombol Hapus (Form Delete) --}}
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:ring-red-300 font-medium rounded-md text-sm px-4 py-2 focus:outline-none transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>

                    {{-- Modal Edit (Per Kategori) --}}
                    <div id="edit-modal-{{ $category->id }}" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-md max-h-full">
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <div
                                    class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Edit Kategori
                                    </h3>
                                    <button type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-toggle="edit-modal-{{ $category->id }}">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                                    class="p-4 md:p-5">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid gap-4 mb-4 grid-cols-2">
                                        <div class="col-span-2">
                                            <label for="name"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                                Kategori</label>
                                            <input type="text" name="name" id="name"
                                                value="{{ $category->nama }}"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required="">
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
                <td colspan="3" class="px-6 py-4 text-center">Belum ada data kategori.</td>
            </tr>
        @endforelse
    </tbody>
</table>
