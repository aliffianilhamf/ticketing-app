<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Menampilkan daftar tiket untuk event tertentu
     */
    public function index(Event $event)
    {
        // Mengambil tiket milik event ini saja
        $tickets = $event->tikets;
        return view('pages.admin.tickets.index', compact('event', 'tickets'));
    }

    /**
     * Menyimpan tiket baru ke dalam event
     */
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'tipe' => 'required|string|max:255', // Misal: VIP, Regular, Presale
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:1',
        ]);

        // Create tiket yang berelasi dengan event ini
        $event->tikets()->create([
            'tipe' => $request->tipe,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Update data tiket
     */
    public function update(Request $request, Event $event, Tiket $ticket)
    {
        $request->validate([
            'tipe' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $ticket->update([
            'tipe' => $request->tipe,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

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
