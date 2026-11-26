<x-app-layout>
    <section class="hero" style="min-height:34vh">
        @include('partials.lens', ['w' => 230])
        <h1 class="mega" style="font-size:clamp(48px,11vw,170px)">Katalog</h1>
    </section>

    @php
        $counts = \App\Models\Equipment::selectRaw('category, count(*) as n')
            ->groupBy('category')
            ->pluck('n', 'category');
    @endphp

    <div class="sec" style="padding-bottom:56px">

        @if (session('ok'))
            <div class="bg-green-100 p-3" style="margin-top:16px">
                {{ session('ok') }}
                <a href="{{ route('cart') }}" class="text-blue-600">
                    Lihat keranjang →
                </a>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 p-3" style="margin-top:16px">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="rowh" style="justify-content:flex-start;align-items:flex-end">
            <input type="hidden" name="category" value="{{ request('category') }}">

            <label class="mono">
                Mulai<br>
                <input type="date" name="start" value="{{ $s }}">
            </label>

            <label class="mono">
                Selesai<br>
                <input type="date" name="end" value="{{ $e }}">
            </label>

            <button class="btn">Cek ketersediaan</button>
        </form>

        <div class="tabs">
            <a class="tab {{ request('category') ? '' : 'on' }}"
               href="{{ route('catalog', request()->except('category')) }}">
                Semua
                <small>{{ $counts->sum() }}</small>
            </a>

            @foreach (\App\Models\Equipment::CATEGORIES as $c)
                <a class="tab {{ request('category') == $c ? 'on' : '' }}"
                   href="{{ route('catalog', array_merge(request()->except('category'), ['category' => $c])) }}">
                    {{ $c }}
                    <small>{{ $counts[$c] ?? 0 }}</small>
                </a>
            @endforeach
        </div>

        <div class="rowh">
            <span class="mono">{{ $s }} → {{ $e }}</span>
            <span class="mono">{{ $items->count() }} items</span>
        </div>

        <div class="cells">

            @forelse ($items as $i)

                @php
                    $pct = $i->stock
                        ? round($i->available / $i->stock * 100)
                        : 0;
                @endphp

                <div class="cell">

                    <div class="thumb">
                        @if ($i->imageUrl())
                            <img
                                src="{{ $i->imageUrl() }}"
                                alt="{{ $i->name }}"
                                style="width:100%;height:100%;object-fit:cover"
                            >
                        @else
                            @include('partials.icon', [
                                'cat' => $i->category,
                                's' => 88
                            ])
                        @endif

                        @if ($i->available < 1)
                            <span class="tag">Habis</span>
                        @endif
                    </div>

                    <span class="mono" style="color:var(--mut)">
                        {{ $i->category }}
                    </span>

                    <b>{{ $i->name }}</b>

                    <p class="desc">{{ $i->description }}</p>

                    <span class="price">
                        Rp{{ number_format($i->price_per_day, 0, ',', '.') }}
                        <small class="mono" style="font-size:11px;color:var(--mut)">
                            / hari
                        </small>
                    </span>

                    <div class="bar">
                        <i @style(['width' => $pct . '%']) aria-hidden="true"></i>
                    </div>

                      <span class="mono {{ $i->available > 0 ? 'text-green-700' : 'text-red-700' }}">
                        Sisa {{ $i->available }} / {{ $i->stock }}
                    </span>

                    <a href="{{ route('calendar', $i) }}"
                       class="mono text-blue-600">
                        Kalender
                    </a>

                    @if ($i->available > 0)
                        <form method="POST"
                              action="{{ route('cart.add') }}"
                              style="display:flex;gap:6px;margin-top:6px">

                            @csrf

                            <input type="hidden"
                                   name="equipment_id"
                                   value="{{ $i->id }}">

                            <input type="hidden"
                                   name="start_date"
                                   value="{{ $s }}">

                            <input type="hidden"
                                   name="end_date"
                                   value="{{ $e }}">

                            <input type="number"
                                   name="qty"
                                   value="1"
                                   min="1"
                                   max="{{ $i->available }}"
                                   style="width:64px">

                            <button class="btn" style="padding:8px 12px">
                                + Keranjang
                            </button>
                        </form>
                    @endif

                </div>

            @empty

                <div class="cell"
                     style="grid-column:1/-1;min-height:160px;justify-content:center;align-items:flex-start">

                    <b>Belum ada peralatan di kategori ini.</b>

                    <a class="btn" href="{{ route('catalog') }}">
                        Lihat semua →
                    </a>

                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>
