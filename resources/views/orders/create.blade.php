@extends('layouts.app')

@section('content')
<div class="card card-app p-4">
    <h4>Buat Pesanan</h4>
    <form action="{{ route('orders.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Pemesan</label>
            <input name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan') }}">
            @error('nama_pemesan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Menu</label>
                <select name="menu_id" id="menu-select" class="form-control">
                    <option value="">-- pilih menu --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}" data-price="{{ $m->harga }}">{{ $m->nama }} - Rp {{ number_format($m->harga) }}</option>
                    @endforeach
                </select>
                @error('menu_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Qty</label>
                <input type="number" min="1" name="qty" id="qty" class="form-control" value="1">
                @error('qty') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Total</label>
                <div class="form-control" id="total-display">Rp 0</div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('orders.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-custom">Pesan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function formatRupiah(val){
    return 'Rp ' + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

document.addEventListener('DOMContentLoaded', function(){
    const menuSelect = document.getElementById('menu-select');
    const qtyInput = document.getElementById('qty');
    const totalDisplay = document.getElementById('total-display');

    function recalc(){
        const opt = menuSelect.selectedOptions[0];
        if(!opt || !opt.dataset.price){
            totalDisplay.textContent = 'Rp 0';
            return;
        }
        const price = parseInt(opt.dataset.price);
        const qty = Math.max(1, parseInt(qtyInput.value || 1));
        const total = price * qty;
        totalDisplay.textContent = formatRupiah(total);
    }

    menuSelect.addEventListener('change', recalc);
    qtyInput.addEventListener('input', recalc);

    recalc();
});
</script>
@endpush
