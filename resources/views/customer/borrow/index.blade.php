@extends('layouts.admin.master', ['title' => 'Data Peminjaman Barang'])

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <h2 class="page-title">Data Peminjaman Barang</h2>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-body">
                
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Peminjam</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($borrows as $bor)
                        <tr>
                            <td>{{ $bor->product->name }}</td>
                            <td>{{ $bor->user->name ?? '-' }}</td>
                            <td>{{ $bor->amount }}</td>
                            <td class="text-capitalize">{{ $bor->status }}</td>
                            <td>{{ $bor->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $borrows->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
