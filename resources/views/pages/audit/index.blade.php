@extends('layout.master')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <h3 class="mb-0">Pantau Aktivitas</h3>
        <form action="{{ route('audit.index') }}" method="GET" class="form-inline m-0">
            <div class="input-group">
                <select name="rentang_waktu" class="form-control" onchange="this.form.submit()">
                    <option value="7" {{ request('rentang_waktu') == '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30"
                        {{ request('rentang_waktu') == '30' || !request('rentang_waktu') ? 'selected' : '' }}>30 Hari
                        Terakhir</option>
                    <option value="semua" {{ request('rentang_waktu') == 'semua' ? 'selected' : '' }}>Semua Waktu</option>
                </select>
            </div>
        </form>
    </div>
    {{-- Tabel aktivitas --}}
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Data Baru</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td class="small">{{ $log->created_at->format('d/m/y H:i') }}</td>
                        <td><strong>{{ $log->user->name }}</strong></td>
                        <td>
                            {{-- logika untuk menampilkan jenis aktivitas dengan label warna --}}
                            {{-- @switch($log->activity)
                                @case('Update Stok')
                                @case('Update Produk')
                                    <span class="badge badge-warning">UPDATE</span>
                                @break

                                @case('Hapus Stok')
                                @case('Hapus Produk')
                                    <span class="badge badge-danger">HAPUS</span>
                                @break

                                @default
                                    <span class="badge badge-success">SIMPAN</span>
                            @endswitch --}}
                            {{-- Logika fleksibel untuk semua jenis aktivitas --}}
                            @if (str_contains(strtolower($log->activity), 'update') || str_contains(strtolower($log->activity), 'edit'))
                                <span class="badge badge-warning">UPDATE</span>
                            @elseif(str_contains(strtolower($log->activity), 'hapus') || str_contains(strtolower($log->activity), 'delete'))
                                <span class="badge badge-danger">HAPUS</span>
                            @elseif(str_contains(strtolower($log->activity), 'simpan') || str_contains(strtolower($log->activity), 'tambah'))
                                <span class="badge badge-success">SIMPAN</span>
                            @else
                                <span class="badge badge-secondary">LOG</span>
                            @endif
                        </td>
                        <td>
                            {{-- logika untuk menampilkan detail aktivitas --}}
                            @if ($log->details)
                                Produk: <strong>{{ $log->details->produk }}</strong><br>
                                <small class="text-muted">Lokasi: {{ $log->details->lokasi }}</small>
                            @else
                                {{ $log->description }}
                            @endif
                        </td>
                        <td>
                            {{-- Logika untuk menampilkan data baru --}}
                            @if ($log->details)
                                <span class="h5 text-primary">{{ $log->details->stok }}</span> <small>Unit</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
