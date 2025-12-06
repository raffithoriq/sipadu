@extends('layouts.landing.mastercustomer', ['title' => 'Permintaan Saya'])

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Daftar Permintaan Barang</h1>

    <table class="table-auto w-full border mb-4">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">Barang</th>
                <th class="p-2 border">Jumlah</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($requests as $req)
            <tr>
                <td class="p-2 border">{{ $req->product->name }}</td>
                <td class="p-2 border">{{ $req->amount }}</td>
                <td class="p-2 border capitalize">{{ $req->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $requests->links() }}
</div>
@endsection
