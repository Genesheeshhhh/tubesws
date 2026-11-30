@props(['car', 'compact' => false])

@php
    $isFavorite = in_array($car->id, session('favorit', []), true);
    $placeholder = asset('images/car-placeholder-gemini.jpg');
    $image = filled($car->imageUrl) ? $car->imageUrl : $placeholder;
@endphp

<article class="card group flex h-full flex-col overflow-hidden border-t border-sky-400/60">
    <div class="relative aspect-[4/3] overflow-hidden bg-white/70">
        <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="block h-full w-full" aria-label="Lihat detail {{ $car->label }}">
            <img src="{{ $image }}" alt="Foto {{ $car->label }}" loading="lazy" decoding="async" referrerpolicy="no-referrer"
                class="h-full w-full object-cover transition duration-700 ease-lux group-hover:scale-[1.06]"
                onerror="this.onerror=null;this.src='{{ $placeholder }}'">
        </a>

        <span class="absolute top-3 left-3 rounded-full border border-sky-300/70 bg-white/85 px-3 py-1 text-[10px] font-bold tracking-[0.16em] text-sky-800 uppercase backdrop-blur">
            {{ $car->brand }}
        </span>

        @if ($car->discountLabel())
            <span class="absolute right-3 bottom-3 chip-promotion text-[11px] shadow-gold">
                {{ $car->discountLabel() }}
            </span>
        @endif

        @if ($car->hasFinancing())
            <span class="absolute bottom-3 left-3 chip border border-sky-400/60 bg-white/85 text-sky-950 shadow-sm backdrop-blur">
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
                class="grid h-11 w-11 place-items-center rounded-full border bg-white/85 shadow-lux backdrop-blur transition hover:scale-105 {{ $isFavorite ? 'border-rose-300/80 text-rose-700' : 'border-sky-400/60 text-sky-800 hover:border-sky-500 hover:text-sky-800' }}"
                aria-label="{{ $isFavorite ? 'Hapus '.$car->label.' dari favorit' : 'Simpan '.$car->label.' ke favorit' }}"
                title="{{ $isFavorite ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z" stroke-linejoin="round"></path>
                </svg>
            </button>
        </form>
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div>
            <h3 class="text-base leading-snug font-semibold text-sky-950">
                <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="transition-colors duration-300 hover:text-sky-800">
                    {{ $car->label }}
                </a>
            </h3>
            <p class="mt-1 text-sm text-sky-700">{{ $car->summary() }}</p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-sky-700">Tahun</dt>
                <dd class="font-semibold text-sky-900 tabular-nums">{{ $car->yearLabel() }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-sky-700">KM</dt>
                <dd class="truncate font-semibold text-sky-900 tabular-nums" title="{{ $car->mileageLabel() }}">{{ $car->mileageLabel() }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-sky-700">Transmisi</dt>
                <dd class="font-semibold text-sky-900">{{ $car->transmission }}</dd>
            </div>
            <div class="flex items-baseline justify-between gap-1">
                <dt class="text-sky-700">Lokasi</dt>
                <dd class="truncate font-semibold text-sky-900" title="{{ $car->location }}">{{ $car->location }}</dd>
            </div>
        </dl>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-sky-200/70 pt-3">
            <div>
                <p class="display text-xl font-semibold text-sky-800 tabular-nums">{{ $car->priceLabel() }}</p>
                <p class="text-xs text-sky-700">{{ $car->postedDiff() }}</p>
            </div>

            <a href="{{ route('mobil.show', ['car' => $car->id]) }}" class="btn-secondary px-3 py-1.5 text-xs">Detail</a>
        </div>
    </div>
</article>
