@extends('layouts.master', ['title' => 'Tambah User'])

@section('content')
    <x-container>
        <div class="col-md-8 mx-auto">
            <x-card title="Tambah User Baru">

                <form action="{{ route('admin.user.store') }}" method="POST">
                    @csrf

                    <x-input name="name" type="text" title="Nama Lengkap" placeholder="Masukkan nama lengkap" />

                    <x-input name="email" type="email" title="Email" placeholder="Masukkan email pengguna" />

                    <x-input name="department" type="text" title="Bidang" placeholder="Masukkan bidang pengguna" />

                    <x-input name="password" type="password" title="Password" placeholder="Masukkan password" />

                    <x-select title="Role" name="role">
                        <option value="">-- Pilih Role --</option>
                        @foreach ($roles as $role)
                            @if ($role->name !== 'customer')
                                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                            @endif
                        @endforeach
                    </x-select>

                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Kembali</a>
                        <x-button-save title="Simpan User" icon="save" class="btn btn-primary" />
                    </div>
                </form>

            </x-card>
        </div>
    </x-container>
@endsection
