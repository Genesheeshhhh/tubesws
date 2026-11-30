@extends('layouts.app')

@section('title', $car->label.' — '.$car->priceLabel())
@section('meta-description', $car->summary().'. '.$car->label.' di '.$car->location.' seharga '.$car->priceLabel().'.')
@section('og-title', $car->label.' — '.$car->priceLabel())
@section('og-description', $car->summary().'. '.$car->label.' di '.$car->location.' seharga '.$car->priceLabel().'.')
@section('og-url', $car->uri)
@section('og-image', $car->imageUrl ?: asset('images/car-placeholder-gemini.jpg'))

@section('konten')
    @php
        $isFavorite = in_array($car->id, session('favorit', []), true);
        $placeholder = asset('images/car-placeholder-gemini.jpg');
        $image = filled($car->imageUrl) ? $car->imageUrl : $placeholder;
        $whatsappUrl = $car->whatsappUrl(route('mobil.show', ['car' => $car->id]));
    @endphp

    <div vocab="https://schema.org/"
         prefix="xsd: http://www.w3.org/2001/XMLSchema# mb: {{ config('semantic.namespaces.mb') }}"
         typeof="Vehicle"
         resource="{{ $car->uri }}">
        @include('partials.rdfa-facts', ['car' => $car])

    <nav aria-label="Breadcrumb" class="text-sm text-sky-700">
        <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('beranda') }}" class="hover:text-sky-800">Beranda</a></li>
            <li aria-hidden="true" class="text-sky-600">/</li>
            <li><a href="{{ route('mobil.index') }}" class="hover:text-sky-800">Katalog mobil</a></li>
            <li aria-hidden="true" class="text-sky-600">/</li>
            <li aria-current="page" class="truncate font-medium text-sky-950">{{ $car->label }}</li>
        </ol>
    </nav>

    <div class="mt-4 grid gap-8 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
        <div>
            <figure class="card overflow-hidden" data-gallery>
                <div class="relative aspect-[4/3] bg-white/70">
                    <img id="foto-utama" data-gallery-image src="{{ $image }}" alt="Foto {{ $car->label }}" class="h-full w-full object-cover" referrerpolicy="no-referrer"
                        onerror="this.onerror=null;this.src='{{ $placeholder }}'">

                    <span class="absolute top-4 left-4 rounded-full bg-white/85 px-3 py-1.5 text-xs font-semibold text-sky-950 backdrop-blur">
                        {{ $car->bodyType }}
                    </span>

                    @if ($car->discountLabel())
                        <span class="absolute top-4 right-4 chip-promotion px-3 py-1.5 text-xs shadow-md shadow-accent-900/20">
                            {{ $car->discountLabel() }}
                        </span>
                    @endif
                </div>
                <figcaption class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 text-xs text-sky-700">
                    <span>Foto iklan</span>
                    <span>{{ $car->imageUrl ? 'Tautan eksternal' : 'Belum ada foto' }}</span>
                </figcaption>
                <div class="flex items-center gap-3 border-t border-sky-200/70 bg-white/70 px-5 py-3">
                    <button type="button" data-gallery-thumb data-gallery-target="foto-utama" aria-current="true"
                        class="rounded-lg ring-2 ring-accent-500 ring-offset-2 ring-offset-ice-50">
                        <img src="{{ $image }}" alt="Thumbnail foto utama" class="h-14 w-20 rounded-lg bg-white/75 object-cover" referrerpolicy="no-referrer"
                            onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                        <span class="sr-only">Tampilkan foto utama</span>
                    </button>
                    <span class="text-xs text-sky-700">Hanya satu foto tersedia pada iklan ini.</span>
                </div>
            </figure>

            <section class="card mt-6 p-6" aria-labelledby="spesifikasi-heading">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 id="spesifikasi-heading" class="display text-2xl font-semibold text-sky-950">Spesifikasi</h2>
                </div>

                <dl class="mt-4 grid gap-x-8 gap-y-0 sm:grid-cols-2">
                    @foreach ($car->specificationRows() as $label => $value)
                        <div class="flex items-baseline justify-between gap-4 border-b border-sky-200/70 py-2.5 text-sm">
                            <dt class="text-sky-700">{{ $label }}</dt>
                            <dd class="text-right font-semibold text-sky-950 tabular-nums">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>

        <div>
            <div class="card p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip-brand">{{ $car->brand }}</span>
                    <span class="chip-neutral">{{ $car->yearLabel() }}</span>
                    <span class="chip-neutral">{{ $car->transmission }}</span>
                    <span class="chip-neutral">{{ $car->drivetrain }}</span>
                    <span class="chip-neutral">{{ $car->fuel }}</span>
                </div>

                <h1 class="display mt-4 text-3xl leading-tight font-semibold text-sky-950 sm:text-4xl">{{ $car->label }}</h1>
                <p class="mt-2 text-sm text-sky-700">{{ $car->summary() }}</p>

                <div class="relative mt-5 overflow-hidden rounded-2xl border border-sky-400/60 bg-gradient-to-br from-sky-200 via-white to-sky-100 p-5 shadow-gold">
                    <div class="orb pointer-events-none absolute -top-12 -right-10 h-32 w-32 rounded-full bg-sky-400/30 blur-2xl" aria-hidden="true"></div>
                    <p class="eyebrow-light relative">Harga iklan</p>
                    <p class="display relative mt-1 text-4xl font-semibold text-sky-800 tabular-nums">{{ $car->priceLabel() }}</p>
                    <p class="mt-1 text-xs text-sky-700">{{ $car->postedAt ? 'Diposting '.$car->postedLabel().' · '.$car->postedDiff() : 'Tanggal posting tidak tersedia' }}</p>
                </div>

                @if ($car->hasFinancing())
                    <div class="mt-4 rounded-2xl border border-sky-200/70 bg-white/70 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold text-sky-950">Simulasi cicilan</p>
                            <span class="chip-verified">Pembiayaan tersedia</span>
                        </div>
                        <dl class="mt-3 grid gap-3 sm:grid-cols-3">
                            <div>
                                <dt class="text-[11px] tracking-wide text-sky-700 uppercase">Angsuran</dt>
                                <dd class="text-sm font-bold text-sky-950 tabular-nums">{{ $car->installmentLabel() ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] tracking-wide text-sky-700 uppercase">Uang muka</dt>
                                <dd class="text-sm font-bold text-sky-950 tabular-nums">{{ $car->downPaymentLabel() ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] tracking-wide text-sky-700 uppercase">Tenor</dt>
                                <dd class="text-sm font-bold text-sky-950">{{ $car->termLabel() ?? '-' }}</dd>
                            </div>
                        </dl>
                        @if ($car->termText && $car->termMonths)
                            <p class="mt-2 text-xs text-sky-700">Teks sumber: <span class="font-mono">{{ $car->termText }}</span></p>
                        @endif
                    </div>
                @endif

                @if ($car->perks() !== [])
                    <div class="mt-4">
                        <p class="text-sm font-bold text-sky-950">Layanan penjual</p>
                        <ul class="mt-2 grid gap-2 sm:grid-cols-2">
                            @foreach ($car->perks() as $perk)
                                <li class="flex items-start gap-2 rounded-xl bg-white/70 px-3 py-2 text-sm">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span><span class="font-medium text-sky-900">{{ $perk['label'] }}</span>: <span class="text-sky-700">{{ $perk['value'] }}</span></span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap gap-2">
                    <form method="POST" action="{{ $isFavorite ? route('favorit.destroy', ['car' => $car->id]) : route('favorit.store', ['car' => $car->id]) }}">
                        @csrf
                        @if ($isFavorite)
                            @method('DELETE')
                        @endif
                        <button type="submit" class="{{ $isFavorite ? 'btn-danger' : 'btn-gold' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z" stroke-linejoin="round"></path>
                            </svg>
                            {{ $isFavorite ? 'Hapus dari favorit' : 'Simpan ke favorit' }}
                        </button>
                    </form>

                    <button type="button"
                        data-chatbot-open
                        data-chatbot-open-message="Ceritakan detail mobil ini"
                        class="btn-secondary">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 2 1.2-4.1A8.5 8.5 0 1 1 21 12Z" stroke-linejoin="round"></path>
                        </svg>
                        Tanya detail ke asisten
                    </button>

                    @if ($whatsappUrl !== null)
                        <a href="{{ $whatsappUrl }}" class="btn bg-emerald-700 text-white shadow-sm shadow-emerald-900/20 hover:bg-emerald-800"
                           target="_blank" rel="noopener noreferrer">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 2 1.2-4.1A8.5 8.5 0 1 1 21 12Z" stroke-linejoin="round"></path>
                            </svg>
                            Tanya via WhatsApp
                        </a>
                    @endif
                </div>

                <p class="mt-4 text-xs text-sky-700">
                    Lokasi: <span class="font-medium text-sky-800">{{ $car->location }}</span>
                </p>
            </div>

        </div>
    </div>

    @include('partials.car-map', ['car' => $car])

    {{-- Informasi dari Wikidata --}}
    @if ($brandWikidata)
        <section class="card mt-6 p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-sky-950">
                    Informasi dari Wikidata
                </h2>

                <span class="chip-verified">Dataset eksternal</span>
            </div>

            <div class="mt-4">
                <p class="text-sm font-semibold text-sky-900">
                    {{ $brandWikidata['label'] }}
                </p>

                <p class="mt-2 text-sm text-sky-700">
                    {{ $brandWikidata['description'] }}
                </p>

                <a
                    href="https://www.wikidata.org/wiki/{{ $brandWikidata['id'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-4 inline-block text-sm font-semibold text-sky-800 hover:underline"
                >
                    Lihat sumber Wikidata →
                </a>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="mt-12" aria-labelledby="terkait-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="terkait-heading" class="display text-2xl font-semibold text-sky-950">Mobil {{ $car->brand }} lainnya</h2>
                    <p class="prose-note mt-1">Iklan lain dengan merek yang sama.</p>
                </div>
                <a href="{{ route('mobil.index', ['brand' => [$car->brand]]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-800">Semua {{ $car->brand }} <span aria-hidden="true">→</span></a>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($related as $item)
                    <x-car-card :car="$item" />
                @endforeach
            </div>
        </section>
    @endif
    </div>
@endsection
