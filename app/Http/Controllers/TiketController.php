<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTiketRequest;
use App\Http\Requests\UpdateTiketRequest;
use App\Models\Tiket;
use App\Models\Event;
use App\Models\Tipe;
use Illuminate\Http\Request;

class TiketController extends Controller
{

    public function index(Event $event)
    {
        // Ambil tiket berdasarkan event
        $tickets = $event->tikets()->latest()->get();
        $tipes = Tipe::all();
        return view('pages.admin.tikets.index', compact('event', 'tickets', 'tipes'));
    }


    public function create(Event $event)
    {
        return view('pages.admin.tikets.create', compact('event'));
    }


    public function store(StoreTiketRequest $request, Event $event)
    {
        $event->tikets()->create($request->validated());

        return redirect()->route('admin.events.tikets.index', $event->id)->with('success', 'Tiket berhasil ditambahkan!');
    }


    public function show(Tiket $tiket)
    {
        return view('pages.admin.tikets.show', compact('tiket'));
    }


    public function edit(Tiket $tiket)
    {
        // Shallow routes: /admin/tickets/{ticket}/edit
        // Butuh load event untuk breadcrumb atau info
        $event = $tiket->event;
        return view('pages.admin.tikets.edit', compact('event', 'tiket'));
    }


    public function update(UpdateTiketRequest $request, Tiket $tiket)
    {
        $tiket->update($request->validated());

        return redirect()->route('admin.events.tikets.index', $tiket->event_id)->with('success', 'Tiket berhasil diperbarui!');
    }


    public function destroy(Tiket $tiket)
    {
        $eventId = $tiket->event_id;
        $tiket->delete();
        // Redirect kembali ke index tiket milik event tersebut
        return redirect()->route('admin.events.tikets.index', $eventId)->with('success', 'Tiket berhasil dihapus!');
    }
}
