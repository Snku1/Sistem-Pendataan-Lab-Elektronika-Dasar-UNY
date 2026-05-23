@extends('layouts.admin')
@section('title', 'Manajemen Penanggung Jawab')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Penanggung Jawab</h2>
    <a href="{{ route('admin.penanggung-jawab.create') }}" class="btn btn-primary rounded-pill"><i class="fas fa-plus me-1"></i>Tambah</a>
</div>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No Kontak</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($list as $i => $pj)
                <tr>
                    <td>{{ $list->firstItem() + $i }}</td>
                    <td>{{ $pj->nama_pj }}</td>
                    <td>{{ $pj->no_kontak ?? '-' }}</td>
                    <td>{{ $pj->email ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.penanggung-jawab.edit', $pj->id_pj) }}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.penanggung-jawab.destroy', $pj->id_pj) }}" method="POST" class="d-inline">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr> @endforelse
            </tbody>
        </table>
    </div>
    {{ $list->links('pagination::bootstrap-5') }}
</div>
@endsection