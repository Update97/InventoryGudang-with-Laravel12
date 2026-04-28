@extends('layout.master')
@section('content')
    <a href="/gudang" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Gudang
    </a>
    <div class="container">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>Tambah Stok Gudang</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('gudang.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_produk" class="form-label">Pilih Produk</label>
                        <select name="id_produk" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach ($produk as $item)
                                <option value="{{ $item->id_produk }}">{{ $item->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stok_sekarang" class="form-label">Stok Sekarang</label>
                        <input type="number" name="stok_sekarang" id="stok_sekarang" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi Gudang</label>
                        <select name="lokasi_id" class="form-control" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}">{{ $lokasi->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
