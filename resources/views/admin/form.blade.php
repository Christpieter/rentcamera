<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">{{ $item->exists ? 'Edit' : 'Tambah' }} Peralatan</h2></x-slot>
<form method="POST" enctype="multipart/form-data" class="max-w-xl mx-auto p-6 space-y-3"
 action="{{ $item->exists ? route('admin.equipment.update',$item) : route('admin.equipment.store') }}">
@csrf @if($item->exists) @method('PUT') @endif
@if($errors->any())<div class="bg-red-100 p-3 rounded">{{ $errors->first() }}</div>@endif
<input name="name" placeholder="Nama" value="{{ old('name',$item->name) }}" class="w-full rounded border-gray-300">
<select name="category" class="w-full rounded border-gray-300">
@foreach(\App\Models\Equipment::CATEGORIES as $c)<option value="{{ $c }}" @selected(old('category',$item->category)==$c)>{{ ucfirst($c) }}</option>@endforeach</select>
<input type="number" name="stock" min="0" placeholder="Stok" value="{{ old('stock',$item->stock) }}" class="w-full rounded border-gray-300">
<input type="number" name="price_per_day" min="0" placeholder="Harga per hari (Rp)" value="{{ old('price_per_day',$item->price_per_day) }}" class="w-full rounded border-gray-300">
<textarea name="description" placeholder="Deskripsi" class="w-full rounded border-gray-300">{{ old('description',$item->description) }}</textarea>
@if($item->imageUrl())
<img src="{{ $item->imageUrl() }}" alt="" style="width:160px;border:1px solid #e6e6e6">
<label class="block"><input type="checkbox" name="remove_image" value="1"> Hapus foto saat ini</label>
@endif
<label class="block">Foto alat (jpg/png/webp, maks 2 MB)<input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="w-full"></label>
<button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
<a href="{{ route('admin.dashboard') }}" class="ml-2 text-gray-600">Batal</a>
</form>
</x-app-layout>
