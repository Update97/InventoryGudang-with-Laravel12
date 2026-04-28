@extends('layout.master')

@section('content')
    <h5>Update Stok Gudang</h5>
    <a href="/gudang" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Stok Gudang
    </a>
    <form action="{{ route('gudang.update', $stok->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label>Produk</label>
                <input type="text" class="form-control" value="{{ $stok->produk->nama_produk }}" readonly>
                <small class="text-muted">Nama produk tidak dapat diubah di menu stok.</small>
            </div>

            <div class="form-group">
                <label for="stok_sekarang">Jumlah Stok Sekarang</label>
                <input type="number" name="stok_sekarang" class="form-control" value="{{ $stok->stok_sekarang }}" required>
            </div>

            <div class="form-group">
                <label>Lokasi Gudang</label>
                <select name="lokasi_id" class="form-control" required>
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach ($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ $stok->lokasi_id == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('gudang.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
