<x-guest-layout>
<div class="auth">
 <div class="auth-l"><div><p class="mono">Masuk</p><h1 class="big">Selamat<br>datang.</h1></div>@include('partials.lens',['w'=>240])</div>
 <form method="POST" action="{{ route('login') }}" class="auth-f">@csrf
  @foreach($errors->all() as $m)<p class="err">{{ $m }}</p>@endforeach
  <label class="mono">Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
  <label class="mono">Password</label><input type="password" name="password" required>
  <label class="mono"><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="btn">Masuk →</button>
  <p class="mono">Belum punya akun? <a href="{{ route('register') }}" style="color:inherit">Daftar</a></p>
 </form>
</div>
</x-guest-layout>
