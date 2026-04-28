@extends('layout.master')
@section('content')
    <h2>Control Data User</h2>
    <a href="/user" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke user
    </a>
     @if (@session('success'))
        <div class="alert alert-info mb-2">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header bg-info text-white">Update Data User</div>
        <div class="card-body">

            {{-- Menampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('user.update', $users->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- Kode Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama users</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap"
                            value="{{ $users->name }}">
                    </div>

                    {{-- Nama Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" placeholder="contoh@gmail.com"
                        value="{{ $users->email }}">
                    </div>

                    {{-- Foto --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto users (Opsional)</label>
                        <input type="file" name="photo" class="form-control"
                        value="{{ $users->photo }}">
                    </div>


                    {{-- Alamat --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ $users->alamat }}">
                    </div>

                    {{-- no_telpon --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">No Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" placeholder="hanya nomor"
                        value="{{ $users->no_telpon }}">
                    </div>

                    {{-- Role users --}}
                    <div class="form-group">
                        <label>Role users</label>
                        <select name="role" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" {{ $users->role == $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 8 karakter"
                        value="{{ $users->password }}">
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan users</button>
                </div>
            </form>
        </div>
    </div>
@endsection
