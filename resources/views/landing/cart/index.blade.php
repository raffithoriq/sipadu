@extends('layouts.landing.mastercustomer', ['title' => 'Cart'])

@section('content')
<div class="w-full py-8 px-4 bg-gray-50 min-h-screen">
    <div class="container mx-auto">

        {{-- Tombol Kembali ke Dashboard --}}
        <div class="mb-5">
            <a href="{{ route('customer.dashboard') }}"
                class="inline-flex items-center px-4 py-2 bg-sky-700 text-white text-sm font-medium rounded-lg shadow hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mt-6">
            {{-- Cart Items --}}
            <div class="md:col-span-8 mt-6">
                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-sky-100 px-5 py-3 text-sky-800 font-semibold border-b">
                        🛒 Barang Anda
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-700">
                            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left w-0">No</th>
                                    <th class="px-4 py-3 text-left">Nama Barang</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($carts as $i => $cart)
                                <tr>
                                    <td class="px-4 py-3 text-rose-600">
                                        <button onclick="deleteData({{ $cart->id }})" title="Hapus">
                                            🧽
                                        </button>
                                        <form id="delete-form-{{ $cart->id }}" action="{{ route('cart.destroy', $cart->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $cart->product->name }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button" class="qty-btn decrement bg-gray-200 text-gray-700 px-2 py-1 rounded"
                                                    data-id="{{ $cart->id }}" data-action="decrease" data-url="{{ route('cart.update', $cart->id) }}">−</button>
                                                <span id="qty-display-{{ $cart->id }}" class="w-8 text-center">{{ $cart->quantity }}</span>
                                                <button type="button" class="qty-btn increment bg-gray-200 text-gray-700 px-2 py-1 rounded"
                                                    data-id="{{ $cart->id }}" data-action="increase" data-url="{{ route('cart.update', $cart->id) }}">+</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="flex items-center justify-center h-48 text-gray-500 text-center">
                                            <div>
                                                <svg class="mx-auto mb-2 w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.6 8M17 13l1.6 8M6 21h12">
                                                    </path>
                                                </svg>
                                                <p>Keranjang Anda Kosong</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                                @if ($carts->count())
                                <tr class="bg-sky-50 font-semibold text-sky-800">
                                    <td class="px-4 py-3"></td>
                                    <td class="px-4 py-3 text-right">Total:</td>
                                    <td id="grand-quantity-display" class="px-4 py-3 text-center">
                                        {{ $grandQuantity }} (Qty)
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Checkout Form --}}
            <div class="md:col-span-4">
                <form action="{{ route('transaction.store') }}" method="POST">
                    @csrf
                    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                        <div class="bg-sky-100 px-5 py-3 text-sky-800 font-semibold border-b">
                            📋 Detail Barang
                        </div>
                        <div class="p-5 space-y-4">
                            <div>
                                <label class="block text-sm text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}"
                                    readonly
                                    class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-600 cursor-not-allowed" />
                            </div>
                            <div>
                                <label class="block text-sm text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}"
                                    readonly
                                    class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-600 cursor-not-allowed" />
                            </div>
                            <div>
                                <label class="block text-sm text-gray-700 mb-1">Divisi</label>
                                <input type="text" name="department" value="{{ Auth::user()->department }}"
                                    readonly
                                    class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-600 cursor-not-allowed" />
                            </div>
                            <div>
                                <label class="block text-sm text-gray-700 mb-1">Total Barang</label>
                                <input type="text" name="grand_total" id="grand-total"
                                    value="{{ $grandQuantity }}"
                                    readonly
                                    class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-600 cursor-not-allowed" />
                            </div>
                            <button type="submit"
                                class="w-full bg-sky-700 hover:bg-sky-800 text-white py-2 rounded-lg transition duration-200">
                                🚀 Konfirmasi Barang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.qty-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const action = this.dataset.action;
            const url = this.dataset.url;
            const display = document.getElementById(`qty-display-${id}`);
            let currentQty = parseInt(display.textContent);

            if (action === 'increase') {
                currentQty++;
            } else if (action === 'decrease' && currentQty > 1) {
                currentQty--;
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    _method: 'PUT',
                    quantity: currentQty,
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    display.textContent = currentQty;
                    updateGrandTotal(data.total_items, data.total_qty);
                } else {
                    alert(data.message || 'Gagal memperbarui jumlah.');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    function updateGrandTotal(totalItems, totalQty) {
        const grandTotalInput = document.getElementById('grand-total');
        if (grandTotalInput) {
            grandTotalInput.value = totalQty;
        }

        const grandQtyDisplay = document.getElementById('grand-quantity-display');
        if (grandQtyDisplay) {
            grandQtyDisplay.innerText = `${totalQty} (Qty)`;
        }
    }

    window.deleteData = function (id) {
        if (confirm("Yakin ingin menghapus item dari keranjang?")) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
});
</script>
@endpush
