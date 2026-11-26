<x-app-layout>
<x-slot name="header"><h2>Keranjang</h2></x-slot>
<div class="sec" style="padding-bottom:56px">
@if(session('ok'))<div class="bg-green-100 p-3" style="margin-top:16px">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="bg-red-100 p-3" style="margin-top:16px">{{ $errors->first() }}</div>@endif
@if(! $c['lines'])
 <div class="cells" style="margin-top:20px"><div class="cell" style="grid-column:1/-1;min-height:160px;justify-content:center;align-items:flex-start">
  <b>Keranjang masih kosong.</b><a class="btn" href="{{ route('catalog') }}">Lihat katalog →</a></div></div>
@else
 <form method="POST" action="{{ route('cart.dates') }}" class="rowh" style="justify-content:flex-start;align-items:flex-end">@csrf
  <label class="mono">Mulai<br><input type="date" name="start_date" value="{{ $c['s'] }}" min="{{ today()->toDateString() }}"></label>
  <label class="mono">Selesai<br><input type="date" name="end_date" value="{{ $c['e'] }}"></label>
  <button class="btn o">Hitung ulang</button><span class="mono">{{ $c['days'] }} hari</span>
 </form>
 <div style="overflow-x:auto"><table>
  <tr><th>Peralatan</th><th>Harga/hari</th><th>Qty</th><th>Tersedia</th><th>Subtotal</th><th></th></tr>
  @foreach($c['lines'] as $l)
  <tr>
   <td><b>{{ $l['eq']->name }}</b><br><span class="mono" style="color:var(--mut)">{{ $l['eq']->category }}</span></td>
   <td>Rp{{ number_format($l['eq']->price_per_day,0,',','.') }}</td>
   <td><form method="POST" action="{{ route('cart.update',$l['eq']) }}" style="display:flex;gap:6px">@csrf @method('PATCH')
    <input type="number" name="qty" value="{{ $l['qty'] }}" min="1" style="width:70px"><button class="btn o" style="padding:6px 10px">OK</button></form></td>
   <td style="color:{{ $l['avail']>=$l['qty']?'#0a7a3d':'#b00020' }}">{{ $l['avail'] }}{{ $l['avail']<$l['qty']?' (kurang)':'' }}</td>
   <td>Rp{{ number_format($l['sub'],0,',','.') }}</td>
   <td><form method="POST" action="{{ route('cart.remove',$l['eq']) }}">@csrf @method('DELETE')<button class="text-blue-600">Hapus</button></form></td>
  </tr>
  @endforeach
 </table></div>
 <div class="rowh" style="margin-top:20px">
  <div><span class="mono" style="color:var(--mut)">Total ({{ $c['days'] }} hari)</span><br><span class="price" style="font-size:36px">Rp{{ number_format($c['total'],0,',','.') }}</span></div>
  <form method="POST" action="{{ route('checkout') }}">@csrf<button class="btn">Checkout &amp; bayar QRIS →</button></form>
 </div>
 <p class="mono" style="color:var(--mut)">Pembayaran via QRIS (GoPay), berlaku 15 menit. Setelah dibayar, pesanan menunggu konfirmasi admin.</p>
@endif
</div>
</x-app-layout>
