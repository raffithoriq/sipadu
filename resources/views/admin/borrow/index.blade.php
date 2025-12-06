@extends('layouts.master', ['title' => 'Data Peminjaman Barang'])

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
                                <th>Request</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($borrows as $bor)
                                <tr>
                                    <td>{{ $bor->product->name }}</td>
                                    <td>{{ $bor->user->name ?? '-' }}</td>
                                    <td>{{ $bor->qty }}</td>
                                    <td class="text-capitalize">{{ $bor->status }}</td>
                                    <td>{{ $bor->request }}</td>
                                    <td>{{ $bor->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if ($bor->status == 'pending')
                                            <form action="{{ route('admin.borrow.approve', $bor->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-success btn-sm">Setujui</button>
                                            </form>

                                            <!-- tombol buka modal -->
                                            <button class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#modalTolak{{ $bor->id }}">
                                                Tolak
                                            </button>

                                            <!-- modal -->
                                            <div class="modal fade" id="modalTolak{{ $bor->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <form action="{{ route('admin.borrow.reject', $bor->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')

                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Alasan Penolakan</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <textarea name="ulasan" class="form-control" placeholder="Tuliskan alasan penolakan..." required></textarea>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger">Kirim
                                                                    Penolakan</button>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">Sudah {{ $bor->status }}</span>
                                        @endif
                                    </td>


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
