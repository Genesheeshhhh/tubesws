@extends('layouts.app')

@section('title', config('semantic.name').' — Katalog mobil bekas Medan')
@section('meta-description', 'Jelajahi '.number_format($statistics['total']).' mobil bekas di Medan. Bandingkan merek, lokasi, harga, dan skema cicilan untuk menemukan mobil yang tepat.')
@section('og-title', 'Mobil Bekas Medan — Katalog Mobil Bekas')
@section('og-description', 'Temukan dan bandingkan mobil bekas di Medan berdasarkan harga, merek, lokasi, dan spesifikasi.')

@section('konten')
    <div vocab="https://schema.org/" typeof="WebSite">
        <meta property="name" content="{{ config('semantic.name') }}">
        <meta property="description" content="Katalog mobil bekas di Medan dengan informasi harga, lokasi, merek, dan cicilan.">
        <meta property="inLanguage" content="id">

    @php
        $highest = (int) $statistics['highest'];
        $highestLabel = $highest >= 1_000_000_000
            ? 'Rp '.number_format($highest / 1_000_000_000, 1, ',', '.').' M'
            : 'Rp '.number_format($highest / 1_000_000, 0, ',', '.').' jt';
        $lowest = (int) $statistics['lowest'];
    @endphp

    <section class="relative overflow-hidden rounded-[2rem] border border-sky-400/50 bg-gradient-to-br from-sky-100 via-white to-sky-100 px-6 py-12 shadow-lux sm:px-10 sm:py-16">
        <div class="orb pointer-events-none absolute -top-28 -right-20 h-80 w-80 rounded-full bg-sky-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="orb orb-slow pointer-events-none absolute -bottom-32 -left-16 h-72 w-72 rounded-full bg-brand-400/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.12]" style="background-image: linear-gradient(rgba(14,165,233,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(14,165,233,.35) 1px, transparent 1px); background-size: 56px 56px;" aria-hidden="true"></div>
        <div class="lux-divider absolute inset-x-10 top-0"></div>

        <div class="relative grid gap-8 lg:grid-cols-1">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-sky-300/70 bg-white/70 px-3.5 py-1.5 text-[11px] font-bold tracking-[0.18em] text-sky-800 uppercase backdrop-blur">
                    <span class="pulse-dot h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                    {{ number_format($statistics['total']) }} iklan aktif di Medan
                </span>

                <h1 class="display mt-5 max-w-2xl text-4xl leading-[1.08] font-semibold text-sky-950 sm:text-6xl">
                    Mobil bekas Medan,<br>
                    <span class="gold-text italic">lebih mudah ditemukan.</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm leading-relaxed text-sky-800/80 sm:text-base">
                    Bandingkan merek, lokasi, harga, dan skema cicilan dalam satu tempat. Simpan mobil favorit, lalu hubungi penjual saat sudah menemukan pilihan yang tepat.
                </p>

                <div class="mt-7 flex flex-wrap gap-2">
                    <a class="inline-flex min-h-11 items-center rounded-full border border-sky-300/60 bg-white/70 px-4 text-xs font-semibold tracking-wide text-sky-900 uppercase backdrop-blur transition hover:border-sky-400/70 hover:bg-sky-100" href="{{ route('mobil.index', ['with_financing' => 1]) }}">Bisa dicicil</a>
                    <a class="inline-flex min-h-11 items-center rounded-full border border-sky-300/60 bg-white/70 px-4 text-xs font-semibold tracking-wide text-sky-900 uppercase backdrop-blur transition hover:border-sky-400/70 hover:bg-sky-100" href="{{ route('mobil.index', ['sort' => 'harga_terendah']) }}">Termurah</a>
                    <a class="inline-flex min-h-11 items-center rounded-full border border-sky-300/60 bg-white/70 px-4 text-xs font-semibold tracking-wide text-sky-900 uppercase backdrop-blur transition hover:border-sky-400/70 hover:bg-sky-100" href="{{ route('mobil.index', ['sort' => 'tahun_terbaru']) }}">Tahun terbaru</a>
                    <a class="inline-flex min-h-11 items-center rounded-full border border-sky-300/60 bg-white/70 px-4 text-xs font-semibold tracking-wide text-sky-900 uppercase backdrop-blur transition hover:border-sky-400/70 hover:bg-sky-100" href="{{ route('mobil.index', ['with_image' => 1]) }}">Ada foto</a>
                </div>

                <form method="GET" action="{{ route('mobil.index') }}" role="search"
                    class="glass-dark mt-7 grid gap-3 rounded-2xl p-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
                    <div class="sm:col-span-2 xl:col-span-1">
                        <label for="hero-q" class="sr-only">Cari merek atau model</label>
                        <input id="hero-q" name="q" type="search" placeholder="Merek / model"
                            class="field border-sky-200 bg-white/85 py-2 placeholder:text-sky-500">
                    </div>
                    <div>
                        <label for="hero-brand" class="sr-only">Merek</label>
                        <select id="hero-brand" name="brand[]" class="field border-sky-200 bg-white/85 py-2">
                            <option value="">Semua merek</option>
                            @foreach ($brandFacets as $facet)
                                <option value="{{ $facet['value'] }}">{{ $facet['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="hero-price" class="sr-only">Harga maksimum</label>
                        <select id="hero-price" name="max_price" class="field border-sky-200 bg-white/85 py-2">
                            <option value="">Semua harga</option>
                            <option value="100000000">≤ Rp100 jt</option>
                            <option value="200000000">≤ Rp200 jt</option>
                            <option value="500000000">≤ Rp500 jt</option>
                            <option value="1000000000">≤ Rp1 M</option>
                        </select>
                    </div>
                    <div>
                        <label for="hero-year" class="sr-only">Tahun minimum</label>
                        <select id="hero-year" name="min_year" class="field border-sky-200 bg-white/85 py-2">
                            <option value="">Semua tahun</option>
                            <option value="2022">2022+</option>
                            <option value="2020">2020+</option>
                            <option value="2018">2018+</option>
                            <option value="2015">2015+</option>
                        </select>
                    </div>
                    <div>
                        <label for="hero-transmission" class="sr-only">Transmisi</label>
                        <select id="hero-transmission" name="transmission[]" class="field border-sky-200 bg-white/85 py-2">
                            <option value="">Semua transmisi</option>
                            <option value="Matic">Matic</option>
                            <option value="Manual">Manual</option>
                        </select>
                    </div>
                    <div>
                        <label for="hero-location" class="sr-only">Lokasi</label>
                        <select id="hero-location" name="location[]" class="field border-sky-200 bg-white/85 py-2">
                            <option value="">Semua lokasi</option>
                            @foreach ($locationFacets as $facet)
                                <option value="{{ $facet['value'] }}">{{ $facet['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-gold min-h-11">Filter</button>
                </form>
            </div>

            <dl class="grid grid-cols-2 gap-3" data-reveal>
                <div class="glass rounded-2xl border-t border-sky-400/70 p-4">
                    <dt class="text-[10px] font-bold tracking-[0.2em] text-sky-700 uppercase">Iklan aktif</dt>
                    <dd class="display mt-1 text-3xl font-semibold text-sky-950 tabular-nums">{{ number_format($statistics['total']) }}</dd>
                </div>
                <div class="glass rounded-2xl border-t border-sky-400/70 p-4">
                    <dt class="text-[10px] font-bold tracking-[0.2em] text-sky-700 uppercase">Merek</dt>
                    <dd class="display mt-1 text-3xl font-semibold text-sky-950 tabular-nums">{{ number_format($statistics['brands']) }}</dd>
                </div>
                <div class="glass rounded-2xl border-t border-sky-400/70 p-4">
                    <dt class="text-[10px] font-bold tracking-[0.2em] text-sky-700 uppercase">Lokasi</dt>
                    <dd class="display mt-1 text-3xl font-semibold text-sky-950 tabular-nums">{{ number_format($statistics['locations']) }}</dd>
                </div>
                <div class="rounded-2xl border-t border-sky-300/70 bg-gradient-to-br from-sky-200 to-sky-100 p-4 shadow-lux">
                    <dt class="text-[10px] font-bold tracking-[0.2em] text-sky-800 uppercase">Harga tertinggi</dt>
                    <dd class="display mt-1 text-2xl font-semibold text-sky-950 tabular-nums">{{ $highestLabel }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="mt-14" aria-labelledby="merek-heading" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Jelajahi merek</p>
                <h2 id="merek-heading" class="mt-1 text-2xl font-semibold text-sky-950 sm:text-3xl">Merek paling banyak</h2>
                <p class="prose-note mt-1">Pilih merek favorit Anda untuk melihat iklan yang tersedia.</p>
            </div>
            <a href="{{ route('mobil.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-800">
                Lihat semua mobil <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($brandFacets as $facet)
                <a href="{{ route('mobil.index', ['brand' => [$facet['value']]]) }}"
                    class="chip-brand min-h-11 px-4 text-sm shadow-sm transition hover:border-sky-400 hover:bg-sky-100 hover:text-sky-900">
                    {{ $facet['label'] }}
                </a>
            @endforeach
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="mt-14" aria-labelledby="unggulan-heading" data-reveal>
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Pilihan kurasi</p>
                    <h2 id="unggulan-heading" class="mt-1 text-2xl font-semibold text-sky-950 sm:text-3xl">Pilihan dengan foto &amp; cicilan</h2>
                    <p class="prose-note mt-1">Iklan terbaru yang punya tautan foto sekaligus skema pembiayaan.</p>
                </div>
                <a href="{{ route('mobil.index', ['with_financing' => 1, 'with_image' => 1]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-800">
                    Semua yang bisa dicicil <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($featured as $car)
                    <x-car-card :car="$car" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-14" aria-labelledby="terbaru-heading" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Baru masuk</p>
                <h2 id="terbaru-heading" class="mt-1 text-2xl font-semibold text-sky-950 sm:text-3xl">Iklan terbaru</h2>
                <p class="prose-note mt-1">Iklan yang baru ditambahkan, diurutkan dari yang paling baru.</p>
            </div>
            <a href="{{ route('mobil.index', ['sort' => 'terbaru']) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-800">
                Lihat semua {{ number_format($statistics['total']) }} iklan <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($latest as $car)
                <x-car-card :car="$car" />
            @endforeach
        </div>
    </section>

    <section class="mt-14 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]" aria-labelledby="lokasi-heading" data-reveal>
        <div class="card p-6">
            <p class="eyebrow">Dekat Anda</p>
            <h2 id="lokasi-heading" class="mt-1 text-2xl font-semibold text-sky-950">Lokasi di sekitar Medan</h2>
            <p class="prose-note mt-1">Pilih kecamatan yang paling dekat dengan Anda.</p>

            <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                @foreach ($locationFacets as $facet)
                    <li>
                        <a href="{{ route('mobil.index', ['location' => [$facet['value']]]) }}"
                            class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-sky-200/70 bg-white/70 px-3.5 text-sm transition hover:border-sky-400 hover:bg-sky-100">
                            <span class="font-medium text-sky-800">{{ $facet['label'] }}</span>
                            <span class="text-xs font-semibold text-sky-700 tabular-nums">{{ $facet['count'] }} iklan</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card overflow-hidden">
            <div class="relative overflow-hidden bg-gradient-to-br from-sky-200 to-sky-100 p-6 text-sky-950">
                <div class="orb pointer-events-none absolute -top-10 -right-10 h-40 w-40 rounded-full bg-sky-400/20 blur-2xl" aria-hidden="true"></div>
                <p class="eyebrow-light">Siap dipakai</p>
                <p class="display relative mt-2 text-5xl font-semibold text-sky-800">{{ number_format($statistics['with_image']) }}</p>
                <p class="relative text-sm text-sky-800/80">iklan sudah dilengkapi foto</p>
            </div>
            <div class="space-y-4 p-6">
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl bg-white/70 p-3 ring-1 ring-sky-200">
                        <dt class="text-xs text-sky-700">Bisa dicicil</dt>
                        <dd class="display text-xl font-semibold text-sky-950 tabular-nums">{{ number_format($statistics['with_financing']) }}</dd>
                    </div>
                    <div class="rounded-xl bg-white/70 p-3 ring-1 ring-sky-200">
                        <dt class="text-xs text-sky-700">Merek</dt>
                        <dd class="display text-xl font-semibold text-sky-950 tabular-nums">{{ number_format($statistics['brands']) }}</dd>
                    </div>
                </dl>
                <p class="prose-note">Gunakan pencarian dan filter untuk mempersempit pilihan. Tekan tombol hati pada iklan untuk menyimpannya ke favorit.</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('mobil.index') }}" class="btn-gold">Mulai cari mobil</a>
                    <a href="{{ route('favorit.index') }}" class="btn-secondary">Lihat favorit</a>
                </div>
            </div>
        </div>
    </section>

    @if ($financing->isNotEmpty())
        <section class="mt-14" aria-labelledby="cicilan-heading" data-reveal>
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Anggaran terencana</p>
                    <h2 id="cicilan-heading" class="mt-1 text-2xl font-semibold text-sky-950 sm:text-3xl">Siap dicicil</h2>
                    <p class="prose-note mt-1">Lihat perkiraan angsuran, uang muka, dan tenor untuk membantu menyusun anggaran.</p>
                </div>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($financing as $car)
                    <x-car-card :car="$car" />
                @endforeach
            </div>
        </section>
    @endif
    </div>
@endsection
