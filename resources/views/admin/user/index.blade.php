@extends('layouts.master', ['title' => 'User'])

@section('content')
    <x-container>
        <div class="col-12">
            <x-card title="DAFTAR USER" class="card-body p-0">

                {{-- Tombol Tambah User --}}
                <div class="p-3">
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addUserModal">
                        <i class="fas fa-plus"></i> Tambah User
                    </button>
                </div>

                {{-- Modal Tambah User --}}
                <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.user.store') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addUserModalLabel">Tambah User Baru</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <x-input name="name" type="text" title="Nama Lengkap" placeholder="Masukkan nama user" />

                                    <x-input name="email" type="email" title="Email" placeholder="Masukkan email user" />

                                    <x-select title="Bidang" name="department">
                                        <option value="">Silahkan Pilih</option>
                                        <option value="Sekretariat">Sekretariat</option>
                                        <option value="Fasyaminduk">Fasyaminduk</option>
                                        <option value="PPPA">PPPA</option>
                                        <option value="SIGA">SIGA</option>
                                        <option value="KG">KG</option>
                                        <option value="DALDUK">DALDUK</option>
                                    </x-select>

                                    
                                    <x-input name="password" type="password" title="Password"
                                        placeholder="Masukkan password" />

                                    <x-select title="Role" name="role">
                                        <option value="">Silahkan Pilih</option>
                                        @foreach ($roles as $role)
                                            @if ($role->name !== 'customer')
                                                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                            @endif
                                        @endforeach
                                    </x-select>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Tabel User --}}
                <x-table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Bidang</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $i => $user)
                            <tr>
                                <td>{{ $i + $users->firstItem() }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->department }}</td>
                                <td>
                                    @foreach ($user->roles as $role)
                                        {{ $role->name }}
                                    @endforeach
                                </td>
                                <td class="d-flex gap-1">
                                    {{-- Tombol Edit --}}
                                    <x-button-modal :id="$user->id" title="" icon="edit" :style="''"
                                        class="btn btn-info btn-sm" />

                                    {{-- Modal Edit --}}
                                    <x-modal :id="$user->id" title="Ubah Data">
                                        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <x-input name="name" type="text" title="Nama" :value="$user->name" />
                                            <x-select title="Role" name="role" :disabled="$user->id === Auth::id()">
                                                <option value="">Silahkan Pilih</option>
                                                @foreach ($roles as $role)
                                                    @if ($role->name !== 'customer')
                                                        <option value="{{ $role->id }}"
                                                            @selected($user->roles()->find($role->id))
                                                            @disabled($user->id === Auth::id())>
                                                            {{ ucfirst($role->name) }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </x-select>
                                            <x-button-save title="Simpan" icon="save" class="btn btn-primary" />
                                        </form>
                                    </x-modal>

                                    {{-- Tombol Delete --}}
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $user->id }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                    {{-- Modal Konfirmasi Delete --}}
                                    <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">
                                                            Konfirmasi Hapus
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus user
                                                        <strong>{{ $user->name }}</strong>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End Modal --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>
            </x-card>
        </div>
    </x-container>
@endsection
