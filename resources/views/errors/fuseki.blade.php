@extends('layouts.app')

@section('title', 'Katalog sedang tidak tersedia')
@section('meta-description', 'Data mobil belum dapat dimuat. Silakan coba lagi beberapa saat lagi.')

@section('konten')
    <div class="mx-auto max-w-2xl">
        <div class="card overflow-hidden">
            <div class="relative overflow-hidden bg-gradient-to-br from-sky-100 via-white to-rose-100 px-6 py-8 text-sky-950">
                <p class="eyebrow-light">503 · Layanan katalog</p>
                <h1 class="display relative mt-2 text-3xl font-semibold">Katalog sedang tidak tersedia</h1>
                <p class="mt-2 text-sm text-rose-800">
                    Kami belum bisa memuat daftar mobil saat ini. Coba muat ulang halaman beberapa saat lagi.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ url()->current() }}" class="btn-primary">Coba lagi</a>
                    <a href="{{ route('beranda') }}" class="btn-secondary">Kembali ke beranda</a>
                </div>

                <details class="rounded-xl border border-sky-200/70 bg-white/70 p-4">
                    <summary class="cursor-pointer text-sm font-semibold text-sky-950">Detail teknis</summary>

                    <div class="mt-4 space-y-4">
                        <div>
                            <p class="text-sm font-semibold text-sky-950">Pesan dari klien</p>
                            <pre class="mt-2 overflow-x-auto rounded-xl bg-sky-700 p-4 font-mono text-xs whitespace-pre-wrap text-sky-950">{{ $message }}</pre>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-sky-950">Langkah perbaikan</p>
                            <ol class="mt-2 list-inside list-decimal space-y-1.5 text-sm text-sky-700">
                                <li>Pastikan Fuseki berjalan di <span class="font-mono text-xs">{{ config('fuseki.base_url') }}</span>.</li>
                                <li>Periksa dataset <span class="font-mono text-xs">{{ config('fuseki.dataset') }}</span> lewat panel admin Fuseki.</li>
                                <li>Muat ulang data dengan perintah di bawah bila graf kosong.</li>
                            </ol>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-sky-950">Perintah terminal</p>
                            <pre class="mt-2 overflow-x-auto rounded-xl bg-sky-700 p-4 font-mono text-xs text-sky-950"><code>php artisan fuseki:load --check
php artisan fuseki:load --replace</code></pre>
                        </div>
                    </div>
                </details>
            </div>
        </div>
    </div>
@endsection
