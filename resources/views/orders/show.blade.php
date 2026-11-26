<x-app-layout>
<div class="sec" style="padding:32px 20px 56px;max-width:760px">
 <span class="st st-{{ $order->status }}">{{ $order->label() }}</span>
 <h1 class="big" style="font-size:clamp(36px,6vw,72px)">{{ $order->code }}</h1>
 <p class="mono">{{ $order->start_date->format('d M Y') }} → {{ $order->end_date->format('d M Y') }}</p>

 @if($order->status==='pending_payment')
  <div class="cell" style="align-items:center;margin:20px 0">
   <b>Bayar dengan QRIS DOKU</b>
   <canvas data-doku-qris="{{ $order->qr_string }}" role="img" aria-label="Kode QRIS untuk pembayaran DOKU" style="max-width:100%;border:1px solid var(--line);padding:12px;background:#fff"></canvas>
   <span data-doku-qris-error hidden class="mono" role="alert">Kode QRIS tidak dapat ditampilkan. Muat ulang halaman atau hubungi admin.</span>
   <span class="mono">Berlaku <b id="cd">15:00</b> · Total Rp{{ number_format($order->total,0,',','.') }}</span>
   <span class="mono" style="color:var(--mut)">Pindai dengan aplikasi pembayaran yang mendukung QRIS. Halaman ini otomatis berubah setelah pembayaran diterima.</span>
  </div>
 @elseif($order->status==='waiting_confirmation')
  <div class="cell" style="margin:20px 0"><b>Pembayaran diterima.</b><span class="mono">Menunggu konfirmasi admin. Halaman ini akan berubah otomatis.</span></div>
 @elseif($order->status==='approved')
  <div class="cell" style="margin:20px 0;border-color:#0a7a3d"><b style="color:#0a7a3d">✓ Pesanan disetujui, sudah dapat diambil.</b><span class="mono">Tunjukkan kode {{ $order->code }} saat pengambilan.</span></div>
 @elseif($order->status==='rejected')
  <div class="cell" style="margin:20px 0"><b>Pesanan ditolak admin.</b><span class="mono">Hubungi admin untuk pengembalian dana.</span></div>
 @endif

 <table>
  <tr><th>Peralatan</th><th>Qty</th><th>Harga/hari</th></tr>
  @foreach($order->items as $it)<tr><td>{{ $it->equipment->name }}</td><td>{{ $it->qty }}</td><td>Rp{{ number_format($it->price,0,',','.') }}</td></tr>@endforeach
 </table>
 <p class="price" style="margin-top:16px">Total Rp{{ number_format($order->total,0,',','.') }}</p>
 <a class="btn o" href="{{ route('dashboard') }}">← Dashboard</a>
</div>
<script>
const cur="{{ $order->status }}", fin=['approved','rejected','returned','cancelled'];
if(!fin.includes(cur)) setInterval(async()=>{try{const r=await fetch("{{ route('orders.status',$order) }}",{headers:{Accept:'application/json'}});const d=await r.json();if(d.status!==cur)location.reload()}catch(e){}},4000);
@if($order->status==='pending_payment')
const end=new Date("{{ $order->expires_at->toIso8601String() }}");
setInterval(()=>{const s=Math.max(0,Math.floor((end-new Date())/1000));document.getElementById('cd').textContent=String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0')},1000);
@endif
</script>
</x-app-layout>
