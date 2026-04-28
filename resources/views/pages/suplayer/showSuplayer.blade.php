@extends('layout.master').

@section('content')
    <h2>Controll Data Supplier</h2>

    <a href="/supplier/create" class="btn btn-dark mb-2">† Tambah Data</a>
    @if (@session('success'))
        <div class="alert alert-info mb-2">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="table-responsive">
            <div class="card-header bg-info">Data Supplier</div>
            <div class="card-body">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>no</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No Telpon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suplayer as $suplay)
                            <tr>
                                <td scope="row" class="text-center text-muted" style="width: 5%">{{ $loop->iteration }}
                                </td>
                                <td>{{ $suplay->nama }}</td>
                                <td>{{ $suplay->email }}</td>
                                <td>{{ $suplay->alamat }}</td>
                                <td>{{ $suplay->no_telpon }}</td>
                                <td>
                                    <a href="/supplier/{{ $suplay->id_supplier }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="/supplier/{{ $suplay->id_supplier }}/edit"
                                        class="btn btn-sm btn-outline-warning">Update</a>
                                    @if (auth()->user()->role == 'admin')
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $suplay->id_supplier }}">Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <p>Data tidak ada</p>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    @foreach ($suplayer as $suplay)
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus{{ $suplay->id_supplier }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="/supplier/{{ $suplay->id_supplier }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus Supplier {{ $suplay->nama }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
