<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Menampilkan semua event (Admin Dashboard / List Event)
     */
    public function index()
    {
        $events = Event::with('kategori')->latest()->get();
        return view('pages.admin.events.index', compact('events'));
    }

    /**
     * Menampilkan form tambah event
     */
    public function create()
    {
        $categories = Kategori::all();
        return view('pages.admin.events.create', compact('categories'));
    }

    /**
     * Menyimpan event baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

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
     */
    public function show(Event $event)
    {
        // Load relasi kategori dan tiket
        $event->load(['kategori', 'tikets']);
        return view('pages.events.show', compact('event'));
    }

    /**
     * Menampilkan form edit event
     */
    public function edit(Event $event)
    {
        $categories = Kategori::all();
        return view('pages.admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update event yang sudah ada
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable karena gambar boleh tidak diganti
        ]);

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
