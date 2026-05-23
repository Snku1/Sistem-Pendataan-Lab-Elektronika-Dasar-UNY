@extends('layouts.admin')
@section('title', 'Tambah Penanggung Jawab')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tambah</h2><a href="{{ route('admin.penanggung-jawab.index') }}" class="btn btn-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.penanggung-jawab.store') }}" method="POST">@csrf
            <div class="mb-3"><label>Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="nama_pj" class="form-control" required></div>
            <div class="mb-3"><label>No Kontak</label><input type="text" name="no_kontak" class="form-control"></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection