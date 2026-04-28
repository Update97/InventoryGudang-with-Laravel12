@extends('layout.master')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <div class="container py-4">
        <a href="/supplier" class="btn btn-outline-secondary btn-sm mb-3 rounded-pill">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Supplier
        </a>

        <div class="card card-product">
            <div class="card-header bg-info text-white py-3">
                <i class="fas fa-info-circle me-2"></i> Detail Supplier
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-5 text-center mb-4 mb-md-0">
                        <img src="{{ asset('storage/photo/' . $suplay->photo) }}" {{-- masih error nih pusing --}}
                            class="img-fluid product-img shadow-sm" alt="{{ $suplay->nama }}">
                    </div>
                    {{-- @foreach ($suplay->produks as $itemProduk) --}}
                        
                    <div class="col-md-7">
                        <h2 class="fw-bold mb-1 text-dark">{{ $suplay->nama }}</h2>
                        <p class="price-tag mb-4"></p>

                        <hr class="my-3 opacity-10">

                        <div class="row">
                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-tag me-1"></i> Kategori Supplier</p>
                                <span
                                    class="badge bg-light text-dark border p-2 mb-3">{{ $suplay->kategori->nama_kategori }}</span>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fa fa-building me-1"></i> Nama Perusahaan</p>
                                <span class="badge bg-light text-dark border p-2">{{ $suplay->nama_perusahaan }}</span>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-boxes me-1"></i>Supplier Produk</p>
                                <p class="value-spec {{ $suplay->nama_produk < 10 ? 'text-danger' : '' }}">
                                    40 <small class="text-muted">Unit</small>
                                </p>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-boxes me-1"></i>Memasok</p>
                                <p class="value-spec {{ $suplay->no_telpon < 10 ? 'text-danger' : '' }}">
                                    <small class="text-muted">Unit</small>
                                </p>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-tag me-1"></i> Nomor Telpon</p>
                                <span class="badge bg-light text-dark border p-2">{{ $suplay->no_telpon }}</span>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-envelope-open me-1"></i> Email</p>
                                <span class="badge bg-light text-dark border p-2 mb-3">{{ $suplay->email }}</span>
                            </div>

                            <div class="col-6">
                                <p class="label-spec"><i class="fas fa-address-card me-1"></i> Alamat</p>
                                <p class="text-muted lh-lg" style="text-align: justify;">{{ $suplay->alamat }}</p>
                            </div>
                        </div>

                        <div class="mt-3">
                            <p class="label-spec"><i class="fas fa-align-left me-1"></i> Profile Supplier</p>
                            <p class="text-muted lh-lg" style="text-align: justify;">
                                {{ $suplay->profile }}
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <a href="/supplier/{{ $suplay->id_supplier }}/edit"
                                class="btn btn-warning text-white rounded-pill px-4">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                    {{-- @endforeach   --}}
                </div>
            </div>
        </div>
    </div>
@endsection
