@extends('layouts.admin')

@section('content')
    <x-sidebar></x-sidebar>

    <div class="p-4 sm:ml-64 min-h-screen flex flex-col">
        <div class="flex-grow">
            <div class="p-4 mt-10">
                <h1 class="text-2xl font-semibold text-heading mb-6">Manajemen Transaksi</h1>

                <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-md border border-default">
                    <table class="w-full text-sm text-left rtl:text-right text-body">
                        <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">ID Order</th>
                                <th scope="col" class="px-6 py-3 font-medium">Pembeli</th>
                                <th scope="col" class="px-6 py-3 font-medium">Event</th>
                                <th scope="col" class="px-6 py-3 font-medium">Tanggal Transaksi</th>
                                <th scope="col" class="px-6 py-3 font-medium">Total Harga</th>
                                <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr
                                    class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                    <td class="px-6 py-4 font-medium text-heading">#{{ $order->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-medium text-heading">{{ $order->user->name }}</span>
                                            <span class="text-xs text-body">{{ $order->user->email }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $order->events->judul ?? 'Event Dihapus' }}</td>
                                    <td class="px-6 py-4">{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4 font-medium text-heading">Rp
                                        {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-md text-sm px-3 py-2">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center">Belum ada transaksi masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <x-admin-footer class="mt-auto"></x-admin-footer>
    </div>
@endsection
