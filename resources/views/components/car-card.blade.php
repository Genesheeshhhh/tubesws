@props(['car', 'compact' => false])

@php
    $isFavorite = in_array($car->id, session('favorit', []), true);
    $placeholder = asset('images/car-placeholder.svg');
    $image = filled($car->imageUrl) ? $car->imageUrl : $placeholder;
@endphp

<article class="card group flex h-full flex-col overflow-hidden hover:-translate-y-0.5 hover:border-accent-200">
    <div class="relative aspect-[4/3] overflow-hidden bg-ice-100">
        <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="block h-full w-full" aria-label="Lihat detail {{ $car->label }}">
            <img src="{{ $image }}" alt="Foto {{ $car->label }}" loading="lazy" decoding="async" referrerpolicy="no-referrer"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                onerror="this.onerror=null;this.src='{{ $placeholder }}'">
        </a>

        <span class="absolute top-3 left-3 rounded-full bg-brand-950/85 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur">
            {{ $car->brand }}
        </span>

        @if ($car->discountLabel())
            <span class="absolute right-3 bottom-3 chip-promotion text-[11px] shadow-md shadow-accent-900/20">
                {{ $car->discountLabel() }}
            </span>
        @endif

        @if ($car->hasFinancing())
            <span class="absolute bottom-3 left-3 chip bg-white/95 text-brand-800 shadow-sm">
                Cicilan <span class="tabular-nums">{{ $car->installmentLabel() }}</span>
            </span>
        @endif

        <form method="POST" action="{{ $isFavorite ? route('favorit.destroy', ['car' => $car->id]) : route('favorit.store', ['car' => $car->id]) }}"
            class="absolute top-3 right-3">
            @csrf
            @if ($isFavorite)
                @method('DELETE')
            @endif
            <button type="submit"
                class="grid h-9 w-9 place-items-center rounded-full border bg-white/95 text-base shadow-sm transition {{ $isFavorite ? 'border-rose-300 text-rose-600' : 'border-brand-100 text-slate-400 hover:border-accent-400 hover:text-accent-600' }}"
                aria-label="{{ $isFavorite ? 'Hapus '.$car->label.' dari favorit' : 'Simpan '.$car->label.' ke favorit' }}"
                title="{{ $isFavorite ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                <span aria-hidden="true">{{ $isFavorite ? '♥' : '♡' }}</span>
            </button>
        </form>
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div>
            <h3 class="text-base leading-snug font-semibold text-slate-900">
                <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="transition hover:text-accent-700">
                    {{ $car->label }}
                </a>
            </h3>
            <p class="mt-1 text-sm text-slate-500">{{ $car->summary() }}</p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-slate-500">Tahun</dt>
                <dd class="font-semibold text-slate-800 tabular-nums">{{ $car->yearLabel() }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-slate-500">KM</dt>
                <dd class="truncate font-semibold text-slate-800 tabular-nums" title="{{ $car->mileageLabel() }}">{{ $car->mileageLabel() }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-slate-500">Transmisi</dt>
                <dd class="font-semibold text-slate-800">{{ $car->transmission }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-slate-500">Lokasi</dt>
                <dd class="truncate font-semibold text-slate-800" title="{{ $car->location }}">{{ $car->location }}</dd>
            </div>
        </dl>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-brand-50 pt-3">
            <div>
                <p class="text-lg font-bold tracking-tight text-accent-700 tabular-nums">{{ $car->priceLabel() }}</p>
                <p class="text-xs text-slate-500">{{ $car->postedDiff() }}</p>
            </div>

            <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="btn-secondary px-3 py-1.5 text-xs">Detail</a>
        </div>
    </div>
</article>
