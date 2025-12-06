@extends('layouts.master', ['title' => 'Barang Keluar'])

@section('content')
    <x-container>
        <div class="col-12">
            <x-card title="DAFTAR BARANG KELUAR" class="card-body p-0">
                <x-table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Customer</th>
                            <th>Bidang</th>
                            <th>Nama Produk</th>
                            <th>Kategori Produk</th>
                            <th>Kuantitas</th>
                            <th>Tanggal Pengambilan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $i => $transaction)
                            <tr>
                                {{-- No --}}
                                <td>{{ $i + $transactions->firstItem() }}</td>

                                {{-- Nama Customer --}}
                                <td>{{ $transaction->user->name }}</td>

                                {{-- Bidang --}}
                                <td>{{ $transaction->user->department ?? '-' }}</td>

                                {{-- Nama Produk --}}
                                <td>
                                    {{ $transaction->product->name ?? '-' }}
                                </td>

                                {{-- Kategori Produk --}}
                                <td>
                                    {{ $transaction->product->category->name ?? ($transaction->category->name ?? '-') }}
                                </td>

                                {{-- Kuantitas --}}
                                <td>
                                    @if ($transaction->product)
                                        {{ $transaction->qty }}
                                    @else
                                        {{ $transaction->qty ?? '-' }}
                                    @endif
                                </td>

                                {{-- Tanggal Pengambilan --}}
                                <td>
                                    @if ($transaction->taken_at)
                                        {{ $transaction->taken_at->format('d M Y H:i') }}
                                    @else
                                        Belum Diambil
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        {{-- Row total --}}
                        <tr>
                            <td colspan="5" class="font-weight-bold text-uppercase">
                                Total Barang Keluar
                            </td>
                            <td class="font-weight-bold text-danger text-right">
                                {{ $grandstock }} Barang
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </x-table>
            </x-card>

            <div class="d-flex justify-content-end">{{ $transactions->links() }}</div>

            <div class="d-flex justify-content-end mb-3">
                <a href="{{ url('export-barang-keluar') }}" class="btn btn-success">Ekspor ke Excel</a>
            </div>
        </div>
    </x-container>
@endsection
