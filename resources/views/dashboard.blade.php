<x-app-layout>
<section class="hero" style="min-height:40vh">
 @include('partials.lens',['w'=>280])
 <h1 class="mega" style="font-size:clamp(44px,11vw,170px)">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
</section>
<div class="mq"><span>{{ str_repeat('DASHBOARD ✦ KERANJANG ✦ QRIS ✦ AMBIL ✦ ', 14) }}</span></div>
<div class="sec" style="padding-bottom:56px">
 @if(session('ok'))<div class="bg-green-100 p-3" style="margin-top:16px">{{ session('ok') }}</div>@endif
 <div class="rowh"><span class="mono">Pesanan saya</span><a class="btn" href="{{ route('catalog') }}">+ Sewa peralatan</a></div>
 <div class="cells">
 @forelse($orders as $o)
  <div class="cell" style="min-height:240px">
   <span class="st st-{{ $o->status }}">{{ $o->label() }}</span>
   <b>{{ $o->code }}</b>
   <span class="mono" style="color:var(--mut)">{{ $o->start_date->format('d M') }} → {{ $o->end_date->format('d M Y') }}</span>
   <p class="desc">@foreach($o->items as $it){{ $it->equipment->name }} ×{{ $it->qty }}@if(! $loop->last), @endif @endforeach</p>
   <span class="price">Rp{{ number_format($o->total,0,',','.') }}</span>
   @if($o->status==='approved')<p class="mono" style="color:#0a7a3d;margin:0">✓ Pesanan disetujui, silakan ambil peralatan.</p>@endif
   <a class="btn {{ $o->status==='pending_payment' ? '' : 'o' }}" href="{{ route('orders.show',$o) }}" style="margin-top:auto;text-align:center">{{ $o->status==='pending_payment' ? 'Bayar sekarang' : 'Detail' }}</a>
  </div>
 @empty
  <div class="cell" style="grid-column:1/-1;min-height:140px;justify-content:center;align-items:flex-start">
   <b>Belum ada pesanan.</b><a class="btn" href="{{ route('catalog') }}">Lihat katalog →</a></div>
 @endforelse
 </div>
</div>
</x-app-layout>
