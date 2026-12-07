<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $sale->invoice_number }} · Kasierin</title>
    <style>
        *{box-sizing:border-box}body{margin:0;padding:28px 14px;background:#f3f5f8;color:#172033;font:13px/1.45 Arial,Helvetica,sans-serif}
        .receipt{width:100%;max-width:380px;margin:0 auto;padding:24px;background:#fff;border:1px solid #e5e9ef;border-radius:12px}
        .center{text-align:center}.brand{font-size:23px;font-weight:800;letter-spacing:-1px}.muted{color:#687589}.rule{border:0;border-top:1px dashed #aeb7c4;margin:15px 0}
        .meta{display:flex;justify-content:space-between;gap:12px;margin:5px 0}.meta span:first-child{color:#687589}
        table{width:100%;border-collapse:collapse;margin:10px 0}th,td{padding:6px 0;text-align:left;vertical-align:top}th:last-child,td:last-child{text-align:right}thead{border-bottom:1px dashed #aeb7c4}
        .total{font-size:17px;font-weight:800}.status{display:inline-block;padding:4px 9px;border-radius:20px;background:#e8f7ee;color:#187344;font-size:11px;font-weight:700}.status.refunded{background:#fff0ed;color:#b43b2e}
        .actions{display:flex;gap:8px;justify-content:center;margin:18px auto 0;max-width:380px}.btn{display:inline-block;border:0;border-radius:8px;padding:10px 14px;text-decoration:none;font-size:13px;font-weight:700;cursor:pointer}.primary{background:#356fe5;color:#fff}.secondary{background:#e9edf3;color:#263449}
        @media print{@page{size:80mm auto;margin:4mm}body{padding:0;background:#fff;font-size:11px}.receipt{max-width:none;width:100%;padding:0;border:0;border-radius:0}.actions{display:none}.brand{font-size:20px}.rule{margin:10px 0}th,td{padding:4px 0}}
        @media(max-width:420px){.receipt{padding:18px}}
    </style>
</head>
<body>
<main class="receipt">
    <header class="center"><div class="brand">kasierin.</div><div class="muted">Terima kasih telah berbelanja</div></header>
    <hr class="rule">
    <div class="meta"><span>No. Transaksi</span><strong>{{ $sale->invoice_number }}</strong></div>
    <div class="meta"><span>Tanggal</span><strong>{{ optional($sale->sold_at)->format('d/m/Y H:i') ?? $sale->created_at->format('d/m/Y H:i') }}</strong></div>
    <div class="meta"><span>Pelanggan</span><strong>{{ $sale->customer_name ?: 'Pelanggan umum' }}</strong></div>
    @if($sale->customer_phone)<div class="meta"><span>Telepon</span><strong>{{ $sale->customer_phone }}</strong></div>@endif
    <div class="meta"><span>Status</span><span class="status {{ $sale->status === 'refunded' ? 'refunded' : '' }}">{{ $sale->status === 'refunded' ? 'REFUND' : 'LUNAS' }}</span></div>
    <hr class="rule">
    <table>
        <thead><tr><th>Produk</th><th>Qty</th><th>Total</th></tr></thead>
        <tbody>
        @foreach($sale->items as $item)
            <tr><td>{{ $item->product_name }}<br><small class="muted">Rp {{ number_format($item->unit_price,0,',','.') }} / item</small></td><td>{{ $item->quantity }}</td><td>Rp {{ number_format($item->line_total,0,',','.') }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <hr class="rule">
    <div class="meta"><span>Subtotal</span><strong>Rp {{ number_format($sale->subtotal,0,',','.') }}</strong></div>
    <div class="meta"><span>Diskon</span><strong>Rp {{ number_format($sale->discount,0,',','.') }}</strong></div>
    <div class="meta total"><span>Total</span><strong>Rp {{ number_format($sale->total,0,',','.') }}</strong></div>
    <hr class="rule">
    <div class="meta"><span>Metode pembayaran</span><strong>{{ $sale->payment_method }}</strong></div>
    <div class="meta"><span>Diterima</span><strong>Rp {{ number_format($sale->paid_amount,0,',','.') }}</strong></div>
    <div class="meta"><span>Kembalian</span><strong>Rp {{ number_format($sale->change_amount,0,',','.') }}</strong></div>
    @if($sale->status === 'refunded')
        <hr class="rule"><p class="muted"><strong>Alasan refund:</strong> {{ $sale->refund_reason }}</p>
    @endif
    <hr class="rule">
    <footer class="center"><strong>Terima kasih!</strong><div class="muted">Simpan struk ini sebagai bukti transaksi.</div></footer>
</main>
<div class="actions"><a class="btn secondary" href="{{ route('modules.show','transactions') }}">Kembali ke Transaksi</a><button class="btn primary" type="button" onclick="window.print()">Cetak Struk</button></div>
</body>
</html>