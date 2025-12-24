<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi (Admin)
     */
    public function index()
    {
        // Mengambil semua order dengan relasi user dan event, diurutkan dari yang terbaru
        $orders = Order::with(['user', 'event'])->latest()->get();
        return view('pages.admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail transaksi
     */
    public function show(Order $order)
    {
        // Memuat relasi detail order dan tiket untuk ditampilkan di detail
        $order->load(['user', 'event', 'detailOrders.tiket']);
        return view('pages.admin.orders.show', compact('order'));
    }

    /**
     * Memproses checkout tiket (User)
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'tickets' => 'required|array',
            'tickets.*' => 'integer|min:0',
        ]);

        // Filter tiket yang jumlahnya > 0
        $ticketsToBuy = array_filter($request->tickets, function ($qty) {
            return $qty > 0;
        });

        if (empty($ticketsToBuy)) {
            return back()->with('error', 'Silakan pilih minimal satu tiket.');
        }

        // Hitung total harga dan validasi stok
        $totalHarga = 0;
        $detailOrders = [];
        $eventId = null;

        foreach ($ticketsToBuy as $tiketId => $qty) {
            $tiket = \App\Models\Tiket::findOrFail($tiketId);

            if ($tiket->stok < $qty) {
                return back()->with('error', "Stok tiket {$tiket->tipe} tidak mencukupi.");
            }

            $subtotal = $tiket->harga * $qty;
            $totalHarga += $subtotal;
            $eventId = $tiket->event_id;

            $detailOrders[] = [
                'tiket_id' => $tiketId,
                'jumlah' => $qty,
                'subtotal_harga' => $subtotal,
            ];
        }

        // Buat Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'event_id' => $eventId,
            'total_harga' => $totalHarga,
            'order_date' => now(), // Tambahkan order_date
        ]);

        // Buat Detail Order dan Kurangi Stok
        foreach ($detailOrders as $detail) {
            $order->detailOrders()->create($detail);

            // Kurangi stok tiket
            \App\Models\Tiket::where('id', $detail['tiket_id'])->decrement('stok', $detail['jumlah']);
        }

        return redirect()->route('home')->with('success', 'Pembelian tiket berhasil!');
    }

    /**
     * Menampilkan riwayat pemesanan user yang sedang login
     */
    public function myOrders()
    {
        $orders = Order::with(['event', 'detailOrders.tiket'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.orders.index', compact('orders'));
    }
}
