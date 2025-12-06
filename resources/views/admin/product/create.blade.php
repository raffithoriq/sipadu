@extends('layouts.master', ['title' => 'Produk'])

@section('content')
    <x-container>
        <div class="row">
            <div class="col-12">
                <x-card title="TAMBAH PRODUK" class="card-body">
                    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <x-input name="name" type="text" title="Nama Produk" placeholder="Nama Produk"
                            :value="old('name')" />

                        <x-input name="unit" type="text" title="Satuan Produk" placeholder="Satuan Produk"
                            :value="old('unit')" />


                        <x-select title="Kategori Produk" name="category_id">
                            <option value="">Silahkan Pilih</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-select>

                        <x-input name="stock" type="number" title="Stok Produk" placeholder="Jumlah Stok" :value="old('stock')" />


                        {{-- Perbaikan di sini: hapus :value karena file input tidak boleh pakai value --}}
                        <x-input name="image" type="file" title="Foto Produk" />

                        <x-textarea name="description" title="Deskripsi Produk" placeholder="Deskripsi Produk (Opsional)">
                            {{ old('description') }}
                        </x-textarea>

                        <x-button-save title="Simpan" icon="save" class="btn btn-primary" />

                        <x-button-link title="Kembali" icon="arrow-left" :url="route('admin.product.index')" class="btn btn-dark"
                            style="mr-1" />
                    </form>
                    @if ($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif
                </x-card>
            </div>
        </div>
    </x-container>
@endsection
