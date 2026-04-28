@extends('layout.master')

@section('content')
    <h1>Update Produk</h1>
    <a href="/product" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Produk
    </a>
    <hr>
    <div class="card">
        <div class="card-header bg-info text-white">Update Produk</div>
        <div class="card-body">
            @if ($errors->any())
                <div style="color: red;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('product/' . $data->id_produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ $data->nama_produk }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $data->harga }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($data_kategori as $kat)
                            <option value="{{ $kat->id_kategori }}"
                                {{ $data->kategori_id == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk Baru (Opsional)</label>
                    <input type="file" name="gambar" class="form-control">

                    @if ($data->gambar)
                        <div class="mt-2">
                            <small class="text-muted">Gambar saat ini:</small><br>
                            <img src="{{ asset('storage/gambar/' . $data->gambar) }}" width="150"
                                class="img-thumbnail mt-1">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_produk" class="form-control">{{ $data->deskripsi_produk }}</textarea>
                </div>

                <div class="col-sm-12 mt-3">
                    
                    <button type="submit" class="btn btn-dark">Update Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
