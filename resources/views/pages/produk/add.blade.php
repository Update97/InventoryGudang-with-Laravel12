@extends('layout.master')
@section('content')
<h2>Kelola Data Produk</h2>
<a href="/product" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Produk
</a>
<div class="card">
    <div class="card-header bg-dark text-white">Tambah Data Produk</div>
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

        <form action="/product" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                {{-- Kode Produk --}}
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" placeholder="Contoh: A001" value="{{ old('kode_produk') }}" readonly>
                </div>

                {{-- Nama Produk --}}
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}">
                </div>

                {{-- Kategori --}}
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($data_kategori as $kat)
                            <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Harga --}}
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Harga Produk</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
                </div>

                {{-- Foto --}}
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                {{-- Deskripsi --}}
                <div class="col-12 mb-3">
                    <label class="form-label">Detail Produk</label>
                    <textarea class="form-control" name="deskripsi_produk" style="height: 100px">{{ old('deskripsi_produk') }}</textarea>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-dark">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection