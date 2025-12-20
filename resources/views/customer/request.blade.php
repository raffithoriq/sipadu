@extends('layouts.landing.mastercustomer', ['title' => 'Daftar Peminjaman'])

@section('content')
    <div class="w-full py-6 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                <div class="col-span-12 lg:col-span-8">
                    <div class="flex flex-col md:flex-row md:justify-between mb-5 gap-4">
                        <div class="flex flex-col">
                            <h1 class="text-gray-700 font-bold text-lg">Daftar Peminjaman Saya</h1>
                            <p class="text-gray-400 text-xs">
                                Riwayat peminjaman barang atas nama akun ini
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-gray-700 border">
                            <thead class="bg-gray-100 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-4 py-3">Jumlah</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Catatan</th>
                                    <th class="px-4 py-3">Tanggal Peminjaman</th>
                                    <th class="px-4 py-3">Tanggal Pengembalian</th>
                                    <th class="px-4 py-3">Tanggal Pengajuan</th>
                                    <th class="px-4 py-3">Tanggal Pengambilan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($borrowings as $borrowing)
                                    <tr class="border-b">
                                        {{-- Nama barang dari relasi product --}}
                                        <td class="px-4 py-3 align-top">
                                            @if ($borrowing->product)
                                                <a href="{{ route('product.show', $borrowing->product->slug) }}"
                                                    class="text-gray-700 hover:underline font-medium">
                                                    {{ $borrowing->product->name }}
                                                </a>
                                            @else
                                                <span class="text-gray-400 italic">Produk tidak ditemukan</span>
                                            @endif
                                        </td>

                                        {{-- Jumlah --}}
                                        <td class="px-4 py-3 align-top">
                                            {{ $borrowing->qty }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-4 py-3 align-top">
                                            {{ $borrowing->status }}
                                        </td>

                                        {{-- Catatan --}}
                                        <td class="px-4 py-3 align-top text-gray-500">
                                            {{ $borrowing->notes ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 align-top text-gray-500">
                                            {{ $borrowing->start_date ? $borrowing->start_date->format('d M Y') : '-' }}
                                        </td>

                                        <td class="px-4 py-3 align-top text-gray-500">
                                            {{ $borrowing->end_date ? $borrowing->end_date->format('d M Y') : '-' }}
                                        </td>

                                        {{-- Tanggal pengajuan --}}
                                        <td class="px-4 py-3 align-top text-gray-500">
                                            {{ $borrowing->created_at->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3 align-top text-gray-500">
                                            {{ $borrowing->taken_at ? $borrowing->taken_at->format('d M Y') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                                            Belum ada peminjaman yang diajukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $borrowings->links() }}
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-4">
                    {{-- Sidebar kalau mau nanti --}}
                </div>
            </div>
        </div>
    </div>
@endsection
