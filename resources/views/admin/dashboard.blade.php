<x-app-layout>
<x-slot name="header"><h2>Admin</h2></x-slot>
<div class="sec" style="padding-bottom:56px">
@if($errors->any())<div class="bg-red-100 p-3" style="margin-top:16px">{{ $errors->first() }}</div>@endif
@if($waiting)<div class="mono" style="background:#fff4cc;border:1px solid var(--ink);padding:14px;margin-top:16px">🔔 {{ $waiting }} pesanan baru sudah dibayar, menunggu konfirmasi Anda.</div>@endif

<form method="POST" action="{{ route('admin.doku') }}" class="rowh" style="justify-content:flex-start">@csrf
 <button class="btn o">Cek koneksi DOKU</button>
 @if(session('doku'))<span class="mono" style="color:{{ session('doku')['ok'] ? '#0a7a3d' : '#b00020' }}">{{ session('doku')['msg'] }}</span>@endif
</form>
<div class="rowh"><span class="mono">Pesanan</span><span class="mono">{{ $items->count() }} jenis · {{ $items->sum('stock') }} unit</span></div>
<div style="overflow-x:auto"><table>
 <tr><th>Kode</th><th>Penyewa</th><th>Peralatan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
 @forelse($orders as $o)
 <tr>
  <td>{{ $o->code }}</td><td>{{ $o->user->name }}</td>
  <td>@foreach($o->items as $it){{ $it->equipment->name }} ×{{ $it->qty }}<br>@endforeach</td>
  <td>{{ $o->start_date->format('d/m') }} – {{ $o->end_date->format('d/m/Y') }}</td>
  <td>Rp{{ number_format($o->total,0,',','.') }}</td>
  <td><span class="st st-{{ $o->status }}">{{ $o->label() }}</span></td>
  <td><form method="POST" action="{{ route('admin.orders.status',$o) }}" style="display:flex;gap:8px">@csrf @method('PATCH')
   @if($o->status==='waiting_confirmation')
    <button name="status" value="approved" class="text-blue-600">Setujui</button>
    <button name="status" value="rejected" class="text-blue-600" onclick="return confirm('Tolak pesanan? Refund dilakukan manual lewat dashboard DOKU.')">Tolak</button>
   @elseif($o->status==='approved')<button name="status" value="returned" class="text-blue-600">Selesai (dikembalikan)</button>@endif
  </form></td>
 </tr>
 @empty<tr><td colspan="7">Belum ada pesanan.</td></tr>@endforelse
</table></div>

<div class="rowh" style="margin-top:32px"><span class="mono">Peralatan</span><a href="{{ route('admin.equipment.create') }}" class="btn">+ Tambah</a></div>
<div style="overflow-x:auto"><table>
 <tr><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga/hari</th><th></th></tr>
 @foreach($items as $i)
 <tr><td>@if($i->imageUrl())<img src="{{ $i->imageUrl() }}" alt="" style="width:36px;height:36px;object-fit:cover;vertical-align:middle;margin-right:8px">@endif{{ $i->name }}</td><td>{{ ucfirst($i->category) }}</td><td>{{ $i->stock }}</td><td>Rp{{ number_format($i->price_per_day,0,',','.') }}</td>
 <td style="display:flex;gap:12px"><a class="text-blue-600" href="{{ route('admin.equipment.edit',$i) }}">Edit</a>
 <form method="POST" action="{{ route('admin.equipment.destroy',$i) }}" onsubmit="return confirm('Hapus peralatan ini?')">@csrf @method('DELETE')<button class="text-blue-600">Hapus</button></form></td></tr>
 @endforeach
</table></div>
</div>
<script>setTimeout(()=>location.reload(),30000)</script>
</x-app-layout>
