<x-guest-layout>
<section class="hero">
 @include('partials.lens',['w'=>440])
 <h1 class="mega">Camera Rental</h1>
</section>
<div class="mq"><span>{{ str_repeat('KAMERA ✦ LENSA ✦ LIGHTING ✦ TRIPOD ✦ GRIP ✦ ', 12) }}</span></div>
<div class="sec">
 <div class="rowh">
  <span class="mono">Sewa kamera, lensa, lighting, tripod &amp; grip</span>
  <span style="display:flex;gap:8px"><a class="btn" href="{{ route('register') }}">Mulai sewa →</a><a class="btn o" href="{{ route('login') }}">Masuk</a></span>
 </div>
 <div class="rowh" id="gear"><span class="mono">Pilih peralatan anda</span><span class="mono">{{ $cats->sum('n') }} item</span></div>
 <div class="cells">
 @foreach(\App\Models\Equipment::CATEGORIES as $name)
  @php $c = $cats[$name] ?? null; @endphp
  <a class="cell" href="{{ route('login') }}" style="text-decoration:none;color:inherit">
   <b>{{ ucfirst($name) }}</b>
   <div class="ic">@include('partials.icon',['cat'=>$name,'s'=>72])</div>
   <span class="mono" style="color:var(--mut)">{{ $c->n ?? 0 }} item · {{ $c->units ?? 0 }} unit</span>
  </a>
 @endforeach
 </div>
 <p class="mono" style="color:var(--mut);padding:24px 0 48px">Login untuk melihat stok real-time, kalender ketersediaan, dan menyewa.</p>
</div>
</x-guest-layout>
