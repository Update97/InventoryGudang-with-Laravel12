@extends('layout.master')
@section('content')
    <h2>Control Data User</h2>
    <a href="/user" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke user
    </a>
    <div class="card">
        <div class="card-header bg-info text-white">Control Data User</div>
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

            <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- Kode Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama user</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap"
                            value="{{ old('name') }}">
                    </div>

                    {{-- Nama Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" placeholder="contoh@gmail.com"
                        value="{{ old('email') }}">
                    </div>

                    {{-- Foto --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto User (Opsional)</label>
                        <input type="file" name="photo" class="form-control">
                    </div>


                    {{-- Alamat --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
                    </div>

                    {{-- no_telpon --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">No Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" placeholder="hanya nomor"
                        value="{{ old('no_telpon') }}">
                    </div>

                    {{-- Role User --}}
                    <div class="form-group">
                        <label>Role User</label>
                        <select name="role" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 8 karakter"
                        value="{{ old('password') }}">
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
@endsection
