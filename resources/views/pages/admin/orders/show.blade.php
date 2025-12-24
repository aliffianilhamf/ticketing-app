@extends('layouts.admin')

@section('content')
    <x-sidebar></x-sidebar>

    <div class="p-4 sm:ml-64 min-h-screen flex flex-col">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-heading">Detail Transaksi #{{ $order->id }}</h1>
                    <a href="{{ route('admin.orders.index') }}"
                        class="text-body bg-white border border-default-medium hover:bg-neutral-secondary-medium font-medium rounded-md text-sm px-4 py-2.5 focus:outline-none">
                        Kembali
                    </a>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    {{-- Informasi Pembeli & Event --}}
                    <div class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6 h-fit">
                        <h3 class="text-lg font-medium text-heading mb-4 border-b border-default pb-2">Informasi Umum</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-body">Nama Pembeli</p>
                                <p class="font-medium text-heading">{{ $order->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-body">Email</p>
                                <p class="font-medium text-heading">{{ $order->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-body">Event</p>
                                <p class="font-medium text-heading">{{ $order->events->judul ?? 'Event Dihapus' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-body">Tanggal Transaksi</p>
                                <p class="font-medium text-heading">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    {{-- Rincian Tiket --}}
                    <div class="bg-neutral-primary-soft border border-default rounded-md shadow-sm p-6">
                        <h3 class="text-lg font-medium text-heading mb-4 border-b border-default pb-2">Rincian Pesanan</h3>
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-body">
                                <thead class="text-xs text-body uppercase bg-neutral-secondary-medium">
                                    <tr>
                                        <th scope="col" class="px-4 py-2">Tipe Tiket</th>
                                        <th scope="col" class="px-4 py-2 text-center">Qty</th>
                                        <th scope="col" class="px-4 py-2 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->detailOrders as $detail)
                                        <tr class="bg-white border-b border-default">
                                            <td class="px-4 py-2 font-medium text-heading">
                                                {{ $detail->tiket->tipe ?? 'Tiket Dihapus' }}
                                                <div class="text-xs text-body font-normal">
                                                    @ Rp
                                                    {{ number_format($detail->subtotal_harga / $detail->jumlah, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-2 text-center">{{ $detail->jumlah }}</td>
                                            <td class="px-4 py-2 text-right font-medium text-heading">
                                                Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-semibold text-heading bg-neutral-secondary-medium">
                                        <td colspan="2" class="px-4 py-3 text-right">Total Bayar</td>
                                        <td class="px-4 py-3 text-right">Rp
                                            {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <x-admin-footer class="mt-auto"></x-admin-footer>
    </div>
@endsection
