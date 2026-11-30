@php
    $description = $description ?? 'Temukan mobil bekas berkualitas di Medan dengan harga, lokasi, dan informasi cicilan yang jelas.';
    $favoriteCount = count(session('favorit', []));
    $navigation = [
        ['label' => 'Beranda', 'route' => 'beranda', 'active' => 'beranda'],
        ['label' => 'Katalog', 'route' => 'mobil.index', 'active' => 'mobil.*'],
        ['label' => 'Favorit', 'route' => 'favorit.index', 'active' => 'favorit.*'],
        ['label' => 'Web Semantik', 'route' => 'semantik.index', 'active' => 'semantik.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('semantic.name'))</title>
    <meta name="description" content="@yield('meta-description', $description)">
    <meta name="theme-color" content="#eaf6ff">
    {{-- Open Graph Protocol --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('semantic.name') }}">
    <meta property="og:title" content="@yield('og-title', config('semantic.name'))">
    <meta property="og:description" content="@yield('og-description', $description)">
    <meta property="og:url" content="@yield('og-url', url()->current())">
    <meta property="og:image" content="@yield('og-image', asset('images/car-placeholder-gemini.jpg'))">
    <meta property="og:locale" content="id_ID">

    @foreach (($jsonLd ?? []) as $graph)
        <script type="application/ld+json">@json($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-brand-50 font-sans text-sky-950 antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:text-sky-950 focus:shadow-lux focus:ring-2 focus:ring-sky-500">
        Lewati ke konten utama
    </a>

    {{-- Benang biru tipis yang menandai progres membaca. --}}
    <div data-scroll-progress class="scroll-progress pointer-events-none fixed inset-x-0 top-0 z-[60] h-0.5 bg-gradient-to-r from-sky-300 via-sky-500 to-sky-200" aria-hidden="true"></div>

    <header class="sticky top-0 z-40 border-b border-sky-400/50 bg-gradient-to-r from-sky-100 via-white to-sky-100 text-sky-950 shadow-lux backdrop-blur-xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-3 py-3">
                <a href="{{ route('beranda') }}" class="group flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-sky-400 to-sky-100 ring-1 ring-sky-400/50 shadow-inner shadow-sky-300/60 transition duration-300 group-hover:ring-sky-400/70" aria-hidden="true">
                        <span class="gold-text display text-lg font-bold">MK</span>
                    </span>
                    <span class="leading-tight">
                        <span class="display block text-lg font-semibold tracking-wide">{{ config('semantic.name') }}</span>
                        <span class="block text-[10px] font-semibold tracking-[0.22em] text-sky-800/80 uppercase">Mobil bekas pilihan di Medan</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="order-3 w-full sm:order-none sm:w-auto sm:flex-1">
                    <ul class="flex flex-wrap items-center gap-1 text-sm font-medium">
                        @foreach ($navigation as $item)
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    @class([
                                        'flex items-center gap-2 rounded-xl px-3 py-2 transition-all duration-300',
                                        'bg-white/80 text-sky-950 shadow-sm ring-1 ring-sky-400/50' => request()->routeIs($item['active']),
                                        'text-sky-800 hover:bg-sky-100 hover:text-sky-800' => ! request()->routeIs($item['active']),
                                    ])
                                    @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                                    {{ $item['label'] }}
                                    @if ($item['route'] === 'favorit.index' && $favoriteCount > 0)
                                        <span class="rounded-full bg-gradient-to-br from-sky-200 to-sky-500 px-2 py-0.5 text-[11px] font-bold text-sky-950 tabular-nums">{{ $favoriteCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="ml-auto flex w-full items-center gap-2 sm:w-auto">
                    <form method="GET" action="{{ route('mobil.index') }}" role="search" class="glass-dark flex min-w-0 flex-1 items-center gap-2 rounded-2xl p-1 sm:flex-none">
                        <label for="global-q" class="sr-only">Cari mobil</label>
                        <input id="global-q" name="q" type="search" value="{{ request()->routeIs('mobil.index') ? request('q') : '' }}"
                            placeholder="Cari Avanza, Toyota, Medan…"
                            class="min-w-0 flex-1 border-0 bg-transparent px-2.5 text-sm text-sky-950 placeholder:text-sky-600 focus:ring-0 sm:w-60">
                        <button type="submit" class="btn-gold shrink-0 px-4 py-2">Cari</button>
                    </form>

                    <button type="button" data-chatbot-open
                        class="btn shrink-0 rounded-2xl border border-sky-300/70 bg-white/70 px-3 text-sky-900 hover:border-sky-400/70 hover:bg-sky-100 hover:text-sky-950"
                        aria-label="Buka asisten mobil">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 2 1.2-4.1A8.5 8.5 0 1 1 21 12Z" stroke-linejoin="round"></path>
                        </svg>
                        <span class="hidden lg:inline">Asisten</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main id="konten" class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6">
        @include('partials.flash')

        @yield('konten')
    </main>

    <footer class="mt-12 border-t border-sky-400/60 bg-gradient-to-b from-sky-100 to-sky-100 text-sky-950">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl ring-1 ring-sky-400/50" aria-hidden="true">
                        <span class="gold-text display text-base font-bold">MK</span>
                    </span>
                    <p class="display text-xl font-semibold">{{ config('semantic.name') }}</p>
                </div>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-sky-800/80">{{ $description }}</p>
                <p class="mt-4 max-w-md text-xs text-sky-700/60">
                    Harga dan ketersediaan dapat berubah. Konfirmasikan detail unit langsung kepada penjual sebelum membeli.
                </p>
            </div>

            <div>
                <p class="eyebrow-light">Jelajahi</p>
                <h2 class="mt-1 text-xl font-semibold">Pilihan Anda</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a class="text-sky-800/85 transition hover:text-sky-700" href="{{ route('mobil.index') }}">Semua mobil</a></li>
                    <li><a class="text-sky-800/85 transition hover:text-sky-700" href="{{ route('mobil.index', ['with_financing' => 1]) }}">Bisa dicicil</a></li>
                    <li><a class="text-sky-800/85 transition hover:text-sky-700" href="{{ route('mobil.index', ['sort' => 'harga_terendah']) }}">Harga terendah</a></li>
                    <li><a class="text-sky-800/85 transition hover:text-sky-700" href="{{ route('mobil.index', ['sort' => 'tahun_terbaru']) }}">Tahun terbaru</a></li>
                    <li><a class="text-sky-800/85 transition hover:text-sky-700" href="{{ route('favorit.index') }}">Favorit Anda</a></li>
                </ul>
            </div>
        </div>

        <div class="lux-divider"></div>
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-5 text-xs text-sky-700/70 sm:px-6">
            <p>&copy; {{ date('Y') }} {{ config('semantic.name') }}. Semua hak dilindungi.</p>
            <button type="button" data-back-to-top class="inline-flex items-center gap-2 font-semibold tracking-wide text-sky-800 uppercase transition hover:text-sky-950">
                Kembali ke atas
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 19V5m-6 6 6-6 6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
        </div>
    </footer>

    @include('partials.chatbot')
    @stack('scripts')
</body>
</html>
