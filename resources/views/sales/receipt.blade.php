<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk {{ $sale->invoice_number }} · Kasierin</title>
<style>
*{box-sizing:border-box}body{margin:0;padding:24px;background:#f3f5f8;color:#172033;font:14px/1.5 Arial,sans-serif}.receipt{width:100%;max-width:420px;margin:0 auto;background:#fff;padding:28px;border:1px solid #e5e9f0;border-radius:12px}.brand{text-align:center;border-bottom:1px dashed #cbd2dc;padding-bottom:18px;margin-bottom:18px}.brand h1{font-size:24px;margin:0;font-weight:800;letter-spacing:-1px}.muted{color:#667085}.meta{display:flex;justify-content:space-between;gap:12px;margin:5px 0;font-size:12px}.items{width:100%;border-collapse:collapse;margin:18px 0}.items td{padding:8px 0;vertical-align:top}.items tr+tr td{border-top:1px solid #eef0f3}.right{text-align:right;white-space:nowrap}.totals{border-top:1px dashed #cbd2dc;padding-top:12px}.total{font-size:18px;font-weight:800}.thanks{text-align:center;margin-top:22px;padding-top:14px;border-top:1px dashed #cbd2dc}.actions{max-width:420px;margin:14px auto;display:flex;gap:8px}.actions button,.actions a{flex:1;padding:11px;border:0;border-radius:8px;background:#2563eb;color:#fff;text-align:center;text-decoration:none;font-weight:700;cursor:pointer}.actions a{background:#e7ecf4;color:#172033}@media print{body{padding:0;background:#fff}.receipt{max-width:none;border:0;border-radius:0;padding:0}.actions{display:none}}
</style>
</head>
<body>
<article class="receipt">
<header class="brand"><h1>kasierin.</h1><div class="muted">Terima kasih telah berbelanja</div></header>
<div class="meta"><span class="muted">No. transaksi</span><strong>{{ $sale->invoice_number }}</strong></div>
<div class="meta"><span class="muted">Tanggal</span><span>{{ $sale->sold_at?->format('d/m/Y H:i') }}</span></div>
<div class="meta"><span class="muted">Pelanggan</span><span>{{ $sale->customer_name ?: 'Pelanggan umum' }}</span></div>
<div class="meta"><span class="muted">Pembayaran</span><span>{{ $sale->payment_method }}</span></div>
<table class="items"><tbody>
@foreach($sale->items as $item)
<tr><td><strong>{{ $item->product_name }}</strong><br><span class="muted">{{ $item->quantity }} x Rp {{ number_format($item->unit_price,0,',','.') }}</span></td><td class="right">Rp {{ number_format($item->line_total,0,',','.') }}</td></tr>
@endforeach
</tbody></table>
<section class="totals">
<div class="meta"><span class="muted">Subtotal</span><span>Rp {{ number_format($sale->subtotal,0,',','.') }}</span></div>
<div class="meta"><span class="muted">Diskon</span><span>Rp {{ number_format($sale->discount,0,',','.') }}</span></div>
<div class="meta total"><span>Total</span><span>Rp {{ number_format($sale->total,0,',','.') }}</span></div>
<div class="meta"><span class="muted">Dibayar</span><span>Rp {{ number_format($sale->paid_amount,0,',','.') }}</span></div>
<div class="meta"><span class="muted">Kembalian</span><strong>Rp {{ number_format($sale->change_amount,0,',','.') }}</strong></div>
</section>
<footer class="thanks"><strong>Terima kasih!</strong><br><span class="muted">Simpan struk ini sebagai bukti transaksi.</span></footer>
</article>
<div class="actions"><button onclick="window.print()">Cetak struk</button><a href="{{ route('modules.show','transactions') }}">Kembali</a></div>
</body>
</html>
