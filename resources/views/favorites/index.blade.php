@extends('layouts.app')

@section('title', 'Favorit — '.config('semantic.name'))
@section('meta-description', 'Daftar mobil bekas Medan yang Anda simpan di sesi ini.')

@section('konten')
    <nav aria-label="Breadcrumb" class="text-sm text-sky-700">
        <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('beranda') }}" class="hover:text-sky-800">Beranda</a></li>
            <li aria-hidden="true" class="text-sky-600">/</li>
            <li aria-current="page" class="font-medium text-sky-950">Favorit</li>
        </ol>
    </nav>

    <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Simpanan Anda</p>
            <h1 class="display mt-1 text-3xl font-semibold text-sky-950 sm:text-4xl">Favorit Anda</h1>
            <p class="prose-note mt-1">
                {{ number_format($cars->count()) }} mobil tersimpan di peramban ini. Daftar favorit tersimpan selama sesi Anda masih aktif.
            </p>
        </div>
        <a href="{{ route('mobil.index') }}" class="btn-secondary">Lanjut jelajah katalog</a>
    </div>

    @if ($cars->isEmpty())
        <div class="card mt-6 p-10 text-center">
            <svg class="mx-auto h-14 w-14 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z" stroke-linejoin="round"></path>
            </svg>
            <h2 class="display mt-3 text-2xl font-semibold text-sky-950">Belum ada mobil favorit</h2>
            <p class="prose-note mx-auto mt-2 max-w-md">Tekan tombol hati pada kartu mobil atau halaman detail untuk menyimpannya di sini.</p>
            <a href="{{ route('mobil.index') }}" class="btn-gold mt-5">Cari mobil sekarang</a>
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($cars as $car)
                <x-car-card :car="$car" />
            @endforeach
        </div>
    @endif
@endsection
