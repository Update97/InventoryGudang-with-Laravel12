@extends('layout.master')

@section('content')
    @if (@session('success'))
        <div class="alert alert-info mb-2">{{ session('success') }}</div>
    @endif
    <div class="container">
        <h3>Controll User</h3>
        <a href="/user/create" class="btn btn-dark mb-2">† Tambah Data</a>
        <div class="card">
            <div class="table-responsive">
                <div class="card-header bg-info"><i class="fas fa-info-circle me-2"></i>Data User</div>
                <div class="card-body">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>no</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td scope="row" class="text-center text-muted" style="width: 5%">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td>{{ $user->status }}</td>
                                    <td>
                                        <a href="/user/{{ $user->id }}/edit"
                                            class="btn btn-sm btn-outline-warning">Update
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapus{{ $user->id }}">Hapus</button>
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
    </div>    
        @foreach ($users as $user)
            <!-- Modal untuk hapus data  -->
            <div class="modal fade" id="hapus{{ $user->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <form action="/user/{{ $user->id }}" method="POST" class="modal-content">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah anda yakin ingin menghapus user {{ $user->name }} ??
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
