@extends('layouts.app')
@section('content')
<div class="card card-app p-4">
    <h4>Tambah Menu</h4>
    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="nama" class="form-control" value="{{ old('nama') }}">
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Harga</label>
                <input name="harga" class="form-control" value="{{ old('harga') }}">
                @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input name="kategori" class="form-control" value="{{ old('kategori') }}">
                @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label class="form-label">Foto (opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('menu.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-custom">Simpan</button>
        </div>
    </form>
</div>
@endsection
