<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Kalender: {{ $equipment->name }} (stok {{ $equipment->stock }})</h2></x-slot>
<div class="max-w-5xl mx-auto p-6">
<a href="{{ route('catalog') }}" class="text-blue-600">← Kembali ke katalog</a>
<div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mt-4">
@foreach($days as $d => $n)
<div class="p-2 rounded text-center {{ $n>0?'bg-green-100':'bg-red-100' }}">
 <div class="text-xs">{{ \Carbon\Carbon::parse($d)->format('D, d M') }}</div><b>{{ $n }}</b> tersedia
</div>
@endforeach
</div></div>
</x-app-layout>
