@extends('layout.master')
@section('content')
    <h2>Control Data Supplier</h2>
    <a href="/supplier" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Supplier
    </a>
    <div class="card">
        <div class="card-header bg-info text-white">Tambah Data Supplier</div>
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

            <form action="/supplier" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- Kode Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap"
                            value="{{ old('nama') }}">
                    </div>

                    {{-- Nama Produk --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ old('email') }}">
                    </div>

                    {{-- Kategori --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Tipe Kategori</label>
                        <select name="id_kategori" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id_kategori }}">{{ $item->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
                    </div>

                    {{-- no_telpon --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">No Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" value="{{ old('no_telpon') }}">
                    </div>
                    
                     {{-- no_telpon --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan') }}">
                    </div>

                    {{-- Foto --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto Supplier</label>
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Profile Supplier</label>
                        <textarea class="form-control" name="profile" style="height: 100px">{{ old('deskripsi_produk') }}</textarea>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
@endsection
