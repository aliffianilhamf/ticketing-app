<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Menampilkan semua event (Admin Dashboard / List Event)
     * 
     * Mengambil semua data event beserta kategorinya, diurutkan dari yang terbaru.
     * Menggunakan eager loading 'kategori' untuk efisiensi query.
     */
    public function index()
    {
        $events = Event::with('kategori')->latest()->get();
        return view('pages.admin.events.index', compact('events'));
    }

    /**
     * Menampilkan form tambah event
     * 
     * Mengambil semua kategori untuk ditampilkan di dropdown form.
     */
    public function create()
    {
        $categories = Kategori::all();
        return view('pages.admin.events.create', compact('categories'));
    }

    /**
     * Menyimpan event baru ke database
     * 
     * Menggunakan StoreEventRequest untuk validasi input.
     * Menangani upload gambar dan penyimpanan data event.
     */
    public function store(StoreEventRequest $request)
    {
        // Upload Gambar
        $gambarPath = $request->file('gambar')->store('events', 'public');

        Event::create([
            'user_id' => Auth::id(), // Mengambil ID user yang sedang login
            'kategori_id' => $request->kategori_id,
            'judul' => $request->nama, // Ubah 'nama' jadi 'judul' (input form tetap 'nama', tapi masuk ke kolom 'judul')
            'deskripsi' => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal, // Ubah 'tanggal' jadi 'tanggal_waktu' (input form tetap 'tanggal')
            'lokasi' => $request->lokasi,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat!');
    }

    /**
     * Menampilkan detail event (Public)
     * 
     * Menampilkan halaman detail event untuk publik.
     * Menggunakan eager loading 'kategori' dan 'tikets' untuk efisiensi.
     */
    public function show(Event $event)
    {
        // Load relasi kategori dan tiket
        $event->load(['kategori', 'tikets']);
        return view('pages.public.events.show', compact('event'));
    }

    /**
     * Menampilkan form edit event
     * 
     * Menampilkan form untuk mengedit event yang sudah ada.
     */
    public function edit(Event $event)
    {
        $categories = Kategori::all();
        return view('pages.admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update event yang sudah ada
     * 
     * Menggunakan UpdateEventRequest untuk validasi input.
     * Menangani update data event dan penggantian gambar jika ada.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = [
            'judul' => $request->nama, // Mapping input 'nama' ke kolom 'judul'
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal, // Mapping input 'tanggal' ke kolom 'tanggal_waktu'
            'lokasi' => $request->lokasi,
        ];

        // Cek jika ada upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }
            // Simpan gambar baru
            $data['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Menghapus event
     * 
     * Menghapus data event dari database dan file gambar terkait dari storage.
     */
    public function destroy(Event $event)
    {
        // Hapus gambar dari storage
        if ($event->gambar) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus!');
    }
}
