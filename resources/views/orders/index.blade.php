@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Daftar Pesanan</h3>
        <small class="text-muted">Kelola pesanan</small>
    </div>

    <div class="d-flex gap-2">
        <form class="d-flex" method="GET" action="{{ route('orders.index') }}">
            <input name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama pemesan atau menu">
            <button class="btn btn-sm btn-custom ms-2">Cari</button>
        </form>
        <a href="{{ route('orders.create') }}" class="btn btn-custom">+ Pesan</a>
    </div>
</div>

<div class="card card-app p-3 mb-3">
    <div class="table-responsive">
        <table class="table table-borderless mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td>{{ $o->nama_pemesan }}</td>
                    <td>{{ $o->menu->nama ?? '-' }}</td>
                    <td>{{ $o->qty }}</td>
                    <td>Rp {{ number_format($o->total,0,',','.') }}</td>
                    <td>{{ $o->tanggal_pesan }}</td>
                    <td>
                        @if($o->status=='pending')
                            <span class="badge badge-status" style="background:var(--c4)">Pending</span>
                        @else
                            <span class="badge badge-status" style="background:var(--c3)">Selesai</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('orders.edit',$o->id) }}" class="btn btn-sm btn-light">Edit</a>
                        <a href="{{ route('orders.export',$o->id) }}" class="btn btn-sm btn-custom">Export</a>

                        <form action="{{ route('orders.destroy',$o->id) }}" method="POST" class="d-inline delete-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center">
    <div>
        Menampilkan {{ $orders->firstItem() ?: 0 }} - {{ $orders->lastItem() ?: 0 }} dari {{ $orders->total() }} data
    </div>
    <div>
        {{ $orders->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.btn-delete').forEach(function(btn){
        btn.addEventListener('click', function(e){
            const form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi hapus',
                text: 'Pesanan akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: '#C83F12'
            }).then((res)=>{
                if(res.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endpush
