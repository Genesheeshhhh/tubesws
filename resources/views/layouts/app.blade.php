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
    <meta name="theme-color" content="#17306b">
    {{-- Open Graph Protocol --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('semantic.name') }}">
    <meta property="og:title" content="@yield('og-title', config('semantic.name'))">
    <meta property="og:description" content="@yield('og-description', $description)">
    <meta property="og:url" content="@yield('og-url', url()->current())">
    <meta property="og:image" content="@yield('og-image', asset('images/car-placeholder.svg'))">
    <meta property="og:locale" content="id_ID">

    @foreach (($jsonLd ?? []) as $graph)
        <script type="application/ld+json">@json($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-ice-50 font-sans text-slate-900 antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:shadow-lg focus:shadow-brand-950/10 focus:ring-2 focus:ring-accent-400">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-brand-800/40 bg-brand-950/95 text-white shadow-lg shadow-brand-950/20 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-3 py-3">
                <a href="{{ route('beranda') }}" class="group flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-accent-500 text-base font-black tracking-tight text-white shadow-inner shadow-accent-900/30" aria-hidden="true">MB</span>
                    <span class="leading-tight">
                        <span class="block text-base font-bold tracking-tight">{{ config('semantic.name') }}</span>
                        <span class="block text-[11px] font-medium text-brand-300">Mobil bekas pilihan di Medan</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="order-3 w-full sm:order-none sm:w-auto sm:flex-1">
                    <ul class="flex flex-wrap items-center gap-1 text-sm font-medium">
                        @foreach ($navigation as $item)
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    @class([
                                        'flex items-center gap-2 rounded-xl px-3 py-2 transition',
                                        'bg-white/15 text-white shadow-sm ring-1 ring-white/20' => request()->routeIs($item['active']),
                                        'text-brand-100 hover:bg-white/10 hover:text-white' => ! request()->routeIs($item['active']),
                                    ])
                                    @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                                    {{ $item['label'] }}
                                    @if ($item['route'] === 'favorit.index' && $favoriteCount > 0)
                                        <span class="rounded-full bg-accent-500 px-2 py-0.5 text-[11px] font-bold text-white tabular-nums">{{ $favoriteCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="ml-auto flex w-full items-center gap-2 sm:w-auto">
                    <form method="GET" action="{{ route('mobil.index') }}" role="search" class="flex min-w-0 flex-1 items-center gap-2 sm:flex-none">
                        <label for="global-q" class="sr-only">Cari mobil</label>
                        <input id="global-q" name="q" type="search" value="{{ request()->routeIs('mobil.index') ? request('q') : '' }}"
                            placeholder="Cari Avanza, Toyota, Medan…"
                            class="field min-w-0 flex-1 border-white/15 bg-white/10 text-white placeholder:text-brand-200 focus:border-accent-300 focus:ring-accent-500/40 sm:w-64">
                        <button type="submit" class="btn shrink-0 bg-accent-500 px-4 text-white hover:bg-accent-400">Cari</button>
                    </form>

                    <button type="button" data-chatbot-open
                        class="btn shrink-0 border border-white/20 bg-white/10 px-3 text-white hover:bg-white/20"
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

    <footer class="mt-10 border-t border-brand-100 bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2">
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-brand-700 text-xs font-black text-white" aria-hidden="true">MB</span>
                    <p class="text-base font-bold text-brand-950">{{ config('semantic.name') }}</p>
                </div>
                <p class="prose-note mt-3 max-w-md">{{ $description }}</p>
                <p class="mt-4 text-xs text-slate-500">
                    Harga dan ketersediaan dapat berubah. Konfirmasikan detail unit langsung kepada penjual sebelum membeli.
                </p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-brand-950">Jelajahi</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a class="text-brand-700 transition hover:text-accent-700 hover:underline" href="{{ route('mobil.index') }}">Semua mobil</a></li>
                    <li><a class="text-brand-700 transition hover:text-accent-700 hover:underline" href="{{ route('mobil.index', ['with_financing' => 1]) }}">Bisa dicicil</a></li>
                    <li><a class="text-brand-700 transition hover:text-accent-700 hover:underline" href="{{ route('mobil.index', ['sort' => 'harga_terendah']) }}">Harga terendah</a></li>
                    <li><a class="text-brand-700 transition hover:text-accent-700 hover:underline" href="{{ route('mobil.index', ['sort' => 'tahun_terbaru']) }}">Tahun terbaru</a></li>
                    <li><a class="text-brand-700 transition hover:text-accent-700 hover:underline" href="{{ route('favorit.index') }}">Favorit Anda</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-brand-50">
            <p class="mx-auto max-w-7xl px-4 py-4 text-xs text-slate-500 sm:px-6">
                &copy; {{ date('Y') }} {{ config('semantic.name') }}. Semua hak dilindungi.
            </p>
        </div>
    </footer>

    @include('partials.chatbot')
    @stack('scripts')
</body>
</html>
