@extends('layout.master')

@section('content')

    <a href="/supplier" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Supplier
    </a>
    @if (@session('success'))
        <div class="alert alert-info mb-2">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header bg-info"><i class="fas fa-info-circle me-2"></i>
            Update Data Supplier
        </div>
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
            <form action="{{ url('supplier/' . $suplay->id_supplier) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama" class="form-control" value="{{ $suplay->nama }}">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $suplay->email }}">
                    </div>
                    <div class="col-sm-6 mb-3-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ $suplay->alamat }}">
                    </div>
                    <div class="col-sm-6 mb-3-12">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" class="form-control" value="{{ $suplay->nama_perusahaan }}">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nomor Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" value="{{ $suplay->no_telpon }}">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto Supplier</label>
                        <input type="file" name="photo" class="form-control">
                        @if ($suplay->photo)
                        <div class="mt-2">
                            <small class="text-muted">Foto saat ini:</small><br>
                            <img src="{{ asset('storage/photo/' . $suplay->photo) }}" width="150"
                                class="img-thumbnail mt-1">
                        </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Profile Supplier</label>
                    <textarea name="profile" class="form-control">{{ $suplay->profile }}</textarea>
                </div>
                <button type="submit" class="btn btn-info">Update Supplier</button>
            </form>
        </div>
    </div>
@endsection
