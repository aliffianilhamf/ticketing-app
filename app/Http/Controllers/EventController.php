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

    public function index()
    {
        $events = Event::with('kategori')->latest()->get();
        return view('pages.admin.events.index', compact('events'));
    }


    public function create()
    {
        $categories = Kategori::all();
        return view('pages.admin.events.create', compact('categories'));
    }

    function store(StoreEventRequest $request)
    {
        // Upload Gambar
        $gambarPath = $request->file('gambar')->store('events', 'public');

        Event::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'judul' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat!');
    }


    public function show(Event $event)
    {
        // Load relasi kategori dan tiket
        $event->load(['kategori', 'tikets']);
        // Cek apakah request datang dari prefix admin
        if (request()->routeIs('admin.events.show')) {
            return view('pages.admin.events.show', compact('event'));
        }
        return view('pages.public.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Kategori::all();
        return view('pages.admin.events.edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = [
            'judul' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal,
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
