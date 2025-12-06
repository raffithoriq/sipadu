@extends('layouts.master', ['title' => 'Kategori'])

@section('content')
    <x-container>
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.category.index') }}" method="GET">
                <x-search name="search" :value="$search" />
            </form>
            <x-card title="DAFTAR KATEGORI" class="card-body p-0">
                <x-table>
                    <thead>
                        <tr>
                            <th style="width: 20%;">No</th>
                            <th style="width: 50%;">Nama Kategori</th> <!-- Set lebar kolom Nama Kategori -->
                            <th style="width: 30%;">Aksi</th> <!-- Set lebar kolom Aksi -->
                        </tr>
                    </thead>
                    <tbody>
                        @if ($categories->count() > 0)
                            @foreach ($categories as $i => $category)
                                <tr>
                                    <td>{{ $i + $categories->firstItem() }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        @can('update-category')
                                            <x-button-modal :id="$category->id" title="" icon="edit" style=""
                                                class="btn btn-info btn-sm" />
                                            <x-modal :id="$category->id" title="Edit - {{ $category->name }}">
                                                <form action="{{ route('admin.category.update', $category->id) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <x-input name="name" type="text" title="Nama Kategori"
                                                        placeholder="Nama Kategori" :value="$category->name" />
                                                    <x-button-save title="Simpan" icon="save" class="btn btn-primary" />
                                                </form>
                                            </x-modal>
                                        @endcan
                                        @can('delete-category')
                                            <x-button-delete :id="$category->id" :url="route('admin.category.destroy', $category->id)" title=""
                                                class="btn btn-danger btn-sm" />
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3">
                                    <div class="alert alert-warning text-center m-0">
                                        Kategori tidak ditemukan.
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </x-table>
            </x-card>
            <div class="">{{ $categories->links() }}</div>
        </div>
        @can('create-category')
            <div class="col-12 col-lg-4">
                <x-card title="TAMBAH KATEGORI" class="card-body">
                    <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <x-input name="name" type="text" title="Nama Kategori" placeholder="Nama Kategori"
                            :value="old('name')" />
                        <x-button-save title="Simpan" icon="save" class="btn btn-primary" />
                    </form>
                </x-card>
            </div>
        @endcan
    </x-container>
@endsection
