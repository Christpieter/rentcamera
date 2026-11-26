<header class="tb">
 <div class="l"><a href="/" class="logo">FRAMERENT</a><span class="mono" id="clk">--:--</span></div>
 <nav class="mono">
 @auth
  <a href="{{ route('catalog') }}">Katalog</a><a href="{{ route('dashboard') }}">Dashboard</a>
  
  @if(auth()->user()->role==='admin')<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
  <a href="{{ route('profile.edit') }}">Profil</a>
 @else
  <a href="/#gear">Peralatan</a><a href="{{ route('login') }}">Masuk</a>
 @endauth
 </nav>
 <div class="r">
 @auth<form method="POST" action="{{ route('logout') }}">@csrf<button class="chip">Keluar</button></form>
 @else<a class="chip" href="{{ route('register') }}">Daftar</a>@endauth
 </div>
</header>
@auth
@if(auth()->user()->role !== 'admin' && ! request()->routeIs('cart'))
<a href="{{ route('cart') }}" class="fab" aria-label="Keranjang" title="Keranjang">
 <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20.5 7H6"/></svg>
 @if(count(session('cart', [])) > 0)<span class="fab-n">{{ count(session('cart', [])) }}</span>@endif
</a>
@endif
@endauth
<script>(function(){var c=document.getElementById('clk');function t(){c.textContent=new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}).replace('.',':')}t();setInterval(t,30000)})()</script>
