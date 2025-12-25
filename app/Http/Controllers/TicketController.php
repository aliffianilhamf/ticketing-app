<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Menampilkan daftar tiket untuk event tertentu
     * 
     * @param Event $event
     * @return \Illuminate\View\View
     */
    public function index(Event $event)
    {
        // Mengambil tiket milik event ini saja
        $tickets = $event->tikets;
        return view('pages.admin.tickets.index', compact('event', 'tickets'));
    }

    /**
     * Menyimpan tiket baru ke dalam event
     * 
     * Menggunakan StoreTicketRequest untuk validasi.
     */
    public function store(StoreTicketRequest $request, Event $event)
    {
        // Create tiket yang berelasi dengan event ini
        $event->tikets()->create($request->validated());

        return redirect()->back()->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Update data tiket
     * 
     * Menggunakan UpdateTicketRequest untuk validasi.
     */
    public function update(UpdateTicketRequest $request, Event $event, Tiket $ticket)
    {
        $ticket->update($request->validated());

        return redirect()->back()->with('success', 'Tiket berhasil diperbarui!');
    }

    /**
     * Hapus tiket
     */
    public function destroy(Event $event, Tiket $ticket)
    {
        $ticket->delete();
        return redirect()->back()->with('success', 'Tiket berhasil dihapus!');
    }
}
