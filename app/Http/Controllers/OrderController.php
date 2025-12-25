<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi (Admin)
     * 
     * Mengambil semua data order beserta user dan event terkait.
     * Diurutkan dari yang terbaru.
     */
    public function index()
    {
        // Mengambil semua order dengan relasi user dan event, diurutkan dari yang terbaru
        $orders = Order::with(['user', 'event'])->latest()->get();
        return view('pages.admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail transaksi
     * 
     * Menampilkan detail lengkap dari sebuah order, termasuk user, event, dan detail tiket.
     */
    public function show(Order $order)
    {
        // Memuat relasi detail order dan tiket untuk ditampilkan di detail
        $order->load(['user', 'event', 'detailOrders.tiket']);
        return view('pages.admin.orders.show', compact('order'));
    }

    /**
     * Memproses checkout tiket (User)
     * 
     * Menangani proses pembelian tiket:
     * 1. Validasi input menggunakan CheckoutRequest.
     * 2. Filter tiket yang dipilih (jumlah > 0).
     * 3. Validasi stok tiket.
     * 4. Hitung total harga.
     * 5. Buat record Order dan DetailOrder.
     * 6. Kurangi stok tiket.
     */
    public function checkout(CheckoutRequest $request)
    {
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
     * 
     * Mengambil data order milik user yang sedang login.
     */
    public function myOrders()
    {
        $orders = Order::with(['event', 'detailOrders.tiket'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.user.orders.index', compact('orders'));
    }
}
