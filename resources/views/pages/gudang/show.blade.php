@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Controll Stok Gudang</h3>
        <a href="/gudang/create" type="button" class="btn btn-dark mb-3">† Tambah Data</a>
        @if (@session('success'))
            <div class="alert alert-info mb-2">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Daftar Produk
                <div class="d-flex gap-2" style="margin-left: 50%">
                    @if (Request()->keyword != '')
                        <a href="/gudang" class="btn btn-outline-success">Reset</a>
                    @endif
                    <form class="input-group" style="width: 350px">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari data stok gudang"
                            aria-label="Recipient's username" aria-describedby="button-addon2">
                        <button class="btn btn-outline-success" type="submit" id="button-addon2">Cari</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Stok Sekarang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stok as $item)
                            <tr>
                                {{-- Mengambil kode & nama dari relasi 'produk' --}}
                                <td>{{ $item->produk->kode_produk }}</td>
                                <td>{{ $item->produk->nama_produk }}</td>

                                {{-- Mengambil stok dari kolom 'stok_sekarang' --}}
                                <td>{{ $item->stok_sekarang }}</td>
                                <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                                <td>
                                    @if ($item->stok_sekarang <= $item->stok_minimum)
                                        <span class="badge bg-danger">Stok Rendah (Min: {{ $item->stok_minimum }})</span>
                                    @else
                                        <span class="badge bg-success">Aman</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/gudang/{{ $item->id }}" class="btn btn-sm btn-outline-info">Edit</a>
                                    <form action="/gudang/{{ $item->id }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#hapus{{ $item->id}}">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Data stok belum tersedia. Silakan sinkronkan produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @foreach ($stok as $item)
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="/gudang/{{ $item->id }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus item ini {{ $item->nama }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
