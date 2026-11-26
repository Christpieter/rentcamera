<x-guest-layout>
<div class="auth">
 <div class="auth-l"><div><p class="mono">Daftar</p><h1 class="big">Mulai<br>sewa.</h1></div>@include('partials.lens',['w'=>240])</div>
 <form method="POST" action="{{ route('register') }}" class="auth-f">@csrf
  @foreach($errors->all() as $m)<p class="err">{{ $m }}</p>@endforeach
  <label class="mono">Nama</label><input type="text" name="name" value="{{ old('name') }}" required autofocus>
  <label class="mono">Email</label><input type="email" name="email" value="{{ old('email') }}" required>
  <label class="mono">Password</label><input type="password" name="password" required>
  <label class="mono">Konfirmasi password</label><input type="password" name="password_confirmation" required>
  <button class="btn">Buat akun →</button>
  <p class="mono">Sudah punya akun? <a href="{{ route('login') }}" style="color:inherit">Masuk</a></p>
 </form>
</div>
</x-guest-layout>
