@extends('layouts.app')
@section('content')
<div class="card card-app p-4">
    <h4>Edit Menu</h4>
    <form action="{{ route('menu.update',$menu->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="nama" class="form-control" value="{{ old('nama',$menu->nama) }}">
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi',$menu->deskripsi) }}</textarea>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Harga</label>
                <input name="harga" class="form-control" value="{{ old('harga',$menu->harga) }}">
                @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input name="kategori" class="form-control" value="{{ old('kategori',$menu->kategori) }}">
                @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label class="form-label">Foto (ganti)</label>
            <input type="file" name="foto" class="form-control">
            @if($menu->foto)
                <img src="{{ asset('storage/'.$menu->foto) }}" height="100" class="mt-2">
            @endif
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('menu.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-custom">Update</button>
        </div>
    </form>
</div>
@endsection
