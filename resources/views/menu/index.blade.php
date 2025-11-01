@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Daftar Menu</h3>
        <small class="text-muted">Kelola menu kantin</small>
    </div>

    <div class="d-flex gap-2">
        <form class="d-flex" method="GET" action="{{ route('menu.index') }}">
            <input name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama atau kategori">
            <button class="btn btn-sm btn-custom ms-2">Cari</button>
        </form>
        <a href="{{ route('menu.create') }}" class="btn btn-custom">+ Tambah Menu</a>
    </div>
</div>

<div class="row g-3">
    @forelse($menus as $m)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card card-app h-100">
            @if($m->foto)
            <img src="{{ asset('storage/'.$m->foto) }}" class="card-img-top" height="160" alt="{{ $m->nama }}">
            @else
            <div style="height:160px; display:flex; align-items:center; justify-content:center; color:rgba(255,242,135,0.12); font-weight:700;">
                No Image
            </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $m->nama }}</h5>
                <p class="small mb-1">{{ $m->kategori }}</p>
                <p class="fw-bold">Rp {{ number_format($m->harga,0,',','.') }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('menu.edit',$m->id) }}" class="btn btn-sm btn-light">Edit</a>

                    <form action="{{ route('menu.destroy',$m->id) }}" method="POST" class="d-inline delete-form">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card card-app p-4 text-center">
            Belum ada menu.
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $menus->links('vendor.pagination.bootstrap-5') }}
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.btn-delete').forEach(function(btn){
        btn.addEventListener('click', function(e){
            const form = this.closest('form');
            Swal.fire({
                title: 'Yakin menghapus?',
                text: "Data menu akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#C83F12',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });
});
</script>
@endpush
