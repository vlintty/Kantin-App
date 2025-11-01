<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
body{ font-family: DejaVu Sans, sans-serif; color:#222; }
.header{ text-align:center; margin-bottom:20px; }
.box{ border:1px solid #ddd; padding:12px; border-radius:6px; }
.table{ width:100%; border-collapse: collapse; margin-top:12px; }
.table th, .table td{ border:1px solid #ddd; padding:8px; text-align:left; }
.total{ text-align:right; margin-top:12px; font-weight:700; }
.small{ font-size:12px; color:#666; }
</style>
</head>
<body>
    <div class="header">
        <h2>KantinApp</h2>
        <div class="small">Invoice Pesanan #{{ $order->id }}</div>
    </div>

    <div class="box">
        <div><strong>Nama Pemesan:</strong> {{ $order->nama_pemesan }}</div>
        <div><strong>Tanggal:</strong> {{ $order->tanggal_pesan }}</div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->menu->nama ?? '-' }}</td>
                <td>Rp {{ number_format($order->menu->harga ?? 0,0,',','.') }}</td>
                <td>{{ $order->qty }}</td>
                <td>Rp {{ number_format($order->total,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">TOTAL: Rp {{ number_format($order->total,0,',','.') }}</div>

    <div style="margin-top:18px;" class="small">Terima kasih sudah memesan. Ini adalah struk resmi.</div>
</body>
</html>
