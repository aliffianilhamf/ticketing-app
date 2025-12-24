<x-app-layout>

    <div class="bg-blue-900 w-full min-h-screen flex flex-col justify-center items-center text-white text-center">
        <h1 class="text-5xl font-bold">Hi, Amankan Tiketmu yuk.</h1>
        <p class="py-6">
            BengTix: Beli tiket, auto asik.
        </p>
    </div>

    <section class="max-w-7xl mx-auto py-8 px-4 md:px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <h2 class="text-2xl font-black uppercase italic">Event</h2>
            <div class="flex gap-2 overflow-x-auto w-full md:w-auto pb-2 no-scrollbar">
                <a href="{{ route('home') }}">
                    <x-ui.category-pill :label="'Semua'" :active="!request('kategori')" />
                </a>
                @foreach ($categories as $kategori)
                    <a href="{{ route('home', ['kategori' => $kategori->id]) }}">
                        <x-ui.category-pill :label="$kategori->nama" :active="request('kategori') == $kategori->id" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($events as $event)
                <x-event-card :title="$event->judul" :date="$event->tanggal_waktu" :location="$event->lokasi" :price="$event->tikets_min_harga" :image="$event->gambar"
                    :href="route('events.show', $event)" />
            @endforeach
        </div>
    </section>
</x-app-layout>
