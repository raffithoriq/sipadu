@extends('layouts.landing.mastercustomer', ['title' => 'Form Peminjaman'])

@section('content')
    <div class="container mx-auto p-6">
        <h1 class="text-xl font-bold mb-6">Form Peminjaman Barang</h1>

        <div class="bg-white rounded-lg border p-6 shadow-md w-full max-w-xl mx-auto">

            <div class="mb-4">
                <label class="text-gray-600 text-sm">Nama Barang</label>
                <input type="text" class="border p-2 rounded w-full bg-gray-100" value="{{ $product->name }}" disabled>
            </div>

            <form action="{{ route('borrow.store', $product->slug) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="text-gray-600 text-sm mb-1">Jumlah Peminjaman</label>
                    <input type="number" name="amount" class="border p-2 rounded w-full focus:outline-none focus:ring"
                        required min="1">
                </div>

                <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="mr-2">
                        <label class="text-gray-600 text-sm mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date"
                            class="border p-2 rounded w-full focus:outline-none focus:ring text-sm" required>
                    </div>
                    <div>
                        <label class="text-gray-600 text-sm mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date"
                            class="border p-2 rounded w-full focus:outline-none focus:ring text-sm" required>
                    </div>
                </div>


                <div class="flex gap-4 mt-6">
                    <a href="{{ route('customer.dashboard') }}"
                        class="bg-gray-300 px-4 py-2 rounded text-sm text-gray-700 hover:bg-gray-400 text-center w-1/2">
                        Batal
                    </a>

                    <button type="submit" class="bg-sky-300 px-4 py-2 rounded text-sm text-gray hover:bg-sky-700 w-1/2">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection
