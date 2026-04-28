@extends('layout.master')
@section('content')
    <div class="container">
        <h2>Manajemen IP Whitelist</h2>
        @if (@session('success'))
            <div class="alert alert-info mb-2">{{ session('success') }}</div>
        @endif
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('manage_ip.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-5">
                            <input type="text" name="ip_address" class="form-control" placeholder="Contoh: 127.0.0.1"
                                required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="label" class="form-control" placeholder="Label (Misal: Kantor)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">Tambah IP</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>IP Address</th>
                    <th>Label</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ips as $ip)
                    <tr>
                        <td>{{ $ip->ip_address }}</td>
                        <td>{{ $ip->label }}</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                        <td>
                            <form action="{{ route('manage_ip.destroy', $ip->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                    data-target="#hapus{{ $ip->id }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @foreach ($ips as $ip)
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus{{ $ip->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('manage_ip.destroy', $ip->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus IP {{ $ip->ip_address }}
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
