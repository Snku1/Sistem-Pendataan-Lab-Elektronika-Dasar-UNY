@extends('layouts.admin')
@section('title', 'Edit Penanggung Jawab')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit</h2><a href="{{ route('admin.penanggung-jawab.index') }}" class="btn btn-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.penanggung-jawab.update', $pj->id_pj) }}" method="POST">@csrf @method('PUT')
            <div class="mb-3"><label>Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="nama_pj" value="{{ old('nama_pj', $pj->nama_pj) }}" class="form-control" required></div>
            <div class="mb-3"><label>No Kontak</label><input type="text" name="no_kontak" value="{{ old('no_kontak', $pj->no_kontak) }}" class="form-control"></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ old('email', $pj->email) }}" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection