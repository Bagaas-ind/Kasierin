@extends('layouts.app')
@section('title','Kasir / POS')
@section('content')
<div class="page-head"><div><h1>Kasir / POS</h1><p class="sub mb-0">Pilih produk, atur jumlah, lalu simpan transaksi.</p></div><a href="{{ route('modules.show','transactions') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history me-1"></i> Riwayat transaksi</a></div>
<div class="row g-3"><div class="col-lg-7"><div class="card p-3"><form class="d-flex gap-2 mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, SKU, atau barcode produk"><button class="btn btn-outline-primary">Cari</button></form><div class="row g-2">@forelse($products as $p)<div class="col-sm-6"><button type="button" class="pos-product w-100 text-start" data-id="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ (int)$p->selling_price }}" data-stock="{{ $p->stock }}" {{ $p->stock<1?'disabled':'' }}><strong>{{ $p->name }}</strong><small>{{ $p->sku }} · Stok {{ $p->stock }} {{ $p->unit }}</small><b>Rp {{ number_format($p->selling_price,0,',','.') }}</b></button></div>@empty<div class="col-12 text-center text-secondary py-5">Produk belum tersedia. Tambahkan produk terlebih dahulu.</div>@endforelse</div>{{ $products->links() }}</div></div>
<div class="col-lg-5"><div class="card p-3 pos-cart"><h5>Keranjang</h5><div id="cartItems" class="py-2"><p class="text-secondary small text-center py-4">Belum ada produk dipilih.</p></div><hr><div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="subtotalText">Rp 0</strong></div><label class="form-label small">Diskon (Rp)</label><input id="discountInput" type="number" min="0" value="0" class="form-control mb-2"><div class="d-flex justify-content-between fs-5 mb-3"><strong>Total</strong><strong id="totalText">Rp 0</strong></div><label class="form-label small">Nama pelanggan (opsional)</label><input id="customerName" class="form-control mb-2" placeholder="Pelanggan umum"><label class="form-label small">Nomor telepon pelanggan (opsional)</label><input id="customerPhone" type="tel" maxlength="30" class="form-control mb-2" placeholder="08xxxxxxxxxx"><label class="form-label small">Metode pembayaran</label><select id="paymentMethod" class="form-select mb-2"><option>Tunai</option><option>QRIS</option><option>Transfer</option><option>Debit</option></select><label class="form-label small">Uang diterima (Rp)</label><input id="paidAmount" type="number" min="0" class="form-control mb-3" placeholder="Masukkan nominal"><div class="d-flex justify-content-between mb-3"><span class="text-secondary">Kembalian</span><strong id="changeText">Rp 0</strong></div><button id="checkoutButton" class="btn btn-primary w-100" disabled>Simpan transaksi</button><div id="posMessage" class="small mt-2" role="status"></div></div></div></div>
@endsection
@push('styles')
<style>.pos-product{border:1px solid #e8edf4;background:#fff;border-radius:10px;padding:13px;display:grid;gap:6px;cursor:pointer;min-height:100px}.pos-product:hover{border-color:#4778e8;background:#f7f9ff}.pos-product:disabled{opacity:.45;cursor:not-allowed}.pos-product strong{font-size:13px}.pos-product small{color:#8490a2;font-size:10px}.pos-product b{color:#4778e8;font-size:12px}.pos-cart{position:sticky;top:15px}.cart-line{display:grid;grid-template-columns:1fr auto;gap:8px;padding:9px 0;border-bottom:1px solid #edf0f4}.cart-line strong{font-size:11px}.cart-line small{display:block;color:#8792a4;font-size:10px}.qty-controls{display:flex;align-items:center;gap:7px}.qty-controls button{border:1px solid #e5eaf1;background:#fff;border-radius:6px;width:25px;height:25px}.qty-controls span{font-size:11px;font-weight:700}@media(max-width:991px){.pos-cart{position:static}}</style>
@endpush
@push('scripts')
<script>
(() => {
 const cart=new Map(), fmt=n=>'Rp '+new Intl.NumberFormat('id-ID').format(n);
 const items=document.getElementById('cartItems'), discount=document.getElementById('discountInput'), paid=document.getElementById('paidAmount');
 const total=()=>Array.from(cart.values()).reduce((s,p)=>s+p.price*p.qty,0);
 function render(){
  items.replaceChildren();
  if(!cart.size){const p=document.createElement('p');p.className='text-secondary small text-center py-4';p.textContent='Belum ada produk dipilih.';items.append(p);}
  cart.forEach(p=>{const row=document.createElement('div');row.className='cart-line';const info=document.createElement('div');const name=document.createElement('strong');name.textContent=p.name;const sub=document.createElement('small');sub.textContent=fmt(p.price)+' / item';info.append(name,sub);const controls=document.createElement('div');controls.className='qty-controls';[['−',-1],['+',1]].forEach(([label,delta])=>{const b=document.createElement('button');b.type='button';b.textContent=label;b.addEventListener('click',()=>{p.qty+=delta;if(p.qty<=0)cart.delete(p.id);else if(p.qty>p.stock)p.qty=p.stock;render();});controls.append(b);});const qty=document.createElement('span');qty.textContent=p.qty;controls.append(qty);row.append(info,controls);items.append(row);});
  const sub=total(), disc=Math.min(Math.max(0,Number(discount.value)||0),sub), due=sub-disc, received=Math.max(0,Number(paid.value)||0);
  document.getElementById('subtotalText').textContent=fmt(sub);document.getElementById('totalText').textContent=fmt(due);document.getElementById('changeText').textContent=fmt(Math.max(0,received-due));
  document.getElementById('checkoutButton').disabled=!cart.size;
 }
 document.querySelectorAll('.pos-product').forEach(b=>b.addEventListener('click',()=>{const id=Number(b.dataset.id),p=cart.get(id)||{id,name:b.dataset.name,price:Number(b.dataset.price),stock:Number(b.dataset.stock),qty:0};if(p.qty<p.stock)p.qty++;cart.set(id,p);render();}));
 discount.addEventListener('input',render);paid.addEventListener('input',render);
 document.getElementById('checkoutButton').addEventListener('click',async e=>{
  const button=e.currentTarget,subtotal=total(),disc=Math.min(Math.max(0,Number(discount.value)||0),subtotal),due=subtotal-disc,received=Number(paid.value);
  if(!Number.isSafeInteger(received)||received<due){document.getElementById('posMessage').textContent='Uang diterima belum mencukupi total.';return;}
  button.disabled=true;button.textContent='Menyimpan...';
  try{
   const response=await fetch('{{ route('sales.store') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({customer_name:document.getElementById('customerName').value,customer_phone:document.getElementById('customerPhone').value,payment_method:document.getElementById('paymentMethod').value,paid_amount:received,discount:disc,items:Array.from(cart.values()).map(p=>({product_id:p.id,quantity:p.qty}))})});
   const payload=await response.json();if(!response.ok)throw new Error(payload.message||Object.values(payload.errors||{}).flat().join(' ')||'Transaksi gagal.');
   const message=document.getElementById('posMessage');message.replaceChildren();const success=document.createElement('div');success.className='text-success';success.textContent='Transaksi '+payload.sale.invoice_number+' berhasil. Total '+fmt(payload.sale.total)+', kembalian '+fmt(payload.sale.change_amount)+'.';const receipt=document.createElement('a');receipt.href=payload.sale.receipt_url;receipt.target='_blank';receipt.rel='noopener';receipt.className='btn btn-sm btn-outline-primary mt-2';receipt.textContent='Lihat / Cetak Struk';message.append(success,receipt);
   cart.clear();discount.value=0;paid.value='';render();
  }catch(err){document.getElementById('posMessage').textContent=err.message;}
  finally{button.disabled=!cart.size;button.textContent='Simpan transaksi';}
 });
 render();
})();
</script>
@endpush
