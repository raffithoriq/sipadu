@extends('layouts.master', ['title' => 'Akun'])

@section('content')
<x-container>
    <div class="col-12">
        <x-card title="PROFILE" class="card-body">
            <form action="{{ route('admin.setting.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <x-input title="Nama" name="name" type="text" placeholder="" :value="$user->name" />
                <x-input title="Email" name="email" type="text" placeholder="" :value="$user->email" />
                <div class="mb-3">
                    <label class="form-label">Bidang</label>
                    <select class="form-select @error('department') is-invalid @enderror" name="department">
                        <option value="" selected>Silahkan Pilih</option>
                        <option value="Sekretariat">Sekretariat</option>
                        <option value="Hukum dan Informasi">Fasyaminduk</option>
                        <option value="Lelang">PPPA</option>
                        <option value="SIGA">SIGA</option>
                        <option value="KG">KG</option>
                        <option value="DALDUK">DALDUK</option>
                    </select>
                    @error('department')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <x-input title="Avatar" name="avatar" type="file" placeholder="" :value="$user->avatar" />
                <x-input title="Password" name="password" type="password" placeholder="" value="" />
                <x-button-save title="Update" icon="save" class="btn btn-primary" />
            </form>
        </x-card>
    </div>
</x-container>
@endsection