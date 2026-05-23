@extends('layouts.admin')

@section('title', 'Manajemen Lokasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Lokasi</h2>
    <a href="{{ route('admin.lokasi.create') }}" class="btn btn-primary rounded-pill">
        <i class="fas fa-plus me-1"></i> Tambah Lokasi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lokasiList as $index => $lok)
                    <tr>
                        <td>{{ $lokasiList->firstItem() + $index }}</td>
                        <td>{{ $lok->nama_lokasi }}</td>
                        <td>{{ $lok->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.lokasi.edit', $lok->id_lokasi) }}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.lokasi.destroy', $lok->id_lokasi) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada lokasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $lokasiList->links('pagination::bootstrap-5') }}
</div>
@endsection