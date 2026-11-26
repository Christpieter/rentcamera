@php $z = $s ?? 64; @endphp
@if($cat === 'lensa')
 @include('partials.lens', ['w' => $z + 24])
@else
<svg viewBox="0 0 64 64" width="{{ $z }}" height="{{ $z }}" fill="none" stroke="#111" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($cat)
 @case('kamera')<rect x="6" y="18" width="52" height="34" rx="4"/><path d="M22 18l4-6h12l4 6"/><circle cx="32" cy="35" r="11"/><circle cx="32" cy="35" r="5"/><circle cx="50" cy="25" r="1.5" fill="#111"/>@break
 @case('lighting')<rect x="10" y="8" width="44" height="28" rx="3"/><path d="M18 16h28M18 22h28M18 28h28M32 36v18M20 58l12-4 12 4"/>@break
 @case('tripod')<rect x="24" y="6" width="16" height="10" rx="2"/><path d="M32 16v8M32 24L14 58M32 24l18 34M32 24v34"/>@break
 @default<path d="M32 6v52M18 58h28M32 18h22"/><circle cx="54" cy="18" r="3"/><rect x="26" y="30" width="12" height="8"/>
@endswitch
</svg>
@endif
