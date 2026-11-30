@php
    $chatSuggestions = [
        'Mobil di bawah 150 juta',
        'SUV matic bisa dicicil',
        'Mobil termurah',
        'Toyota Avanza',
        'Regex: Toyota|Brio',
        'Ada berapa mobil?',
    ];

    $chatUsesAi = in_array(config('gemini.provider'), ['auto', 'ai'], true)
        && filled(config('gemini.api_key'));

    $onDetailPage = request()->routeIs('mobil.show');

    if ($onDetailPage) {
        $chatSuggestions = array_merge(['Ceritakan detail mobil ini'], $chatSuggestions);
    }
@endphp

{{-- Leaflet panes use z-index 400-800, so the assistant must sit above them. --}}
<div data-chatbot data-placeholder="{{ asset('images/car-placeholder-gemini.jpg') }}"
    data-chatbot-car="{{ request()->route('car') ?? '' }}"
    class="fixed inset-x-4 bottom-4 z-[1000] flex flex-col items-end gap-3 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:w-[27rem]">
    <section id="asisten-panel" data-chatbot-panel aria-labelledby="asisten-title" hidden
        class="glass flex max-h-[min(80vh,40rem)] w-full flex-col overflow-hidden rounded-3xl border-sky-300/60 bg-white/85 shadow-lux">
        <header class="relative overflow-hidden border-b border-sky-300/60 bg-gradient-to-r from-sky-100 via-white to-sky-100 px-4 py-3.5 text-sky-950">
            <div class="orb pointer-events-none absolute -top-12 -right-8 h-32 w-32 rounded-full bg-sky-400/20 blur-2xl" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl border border-sky-300/70 bg-white/70">
                        <svg class="h-5 w-5 text-sky-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 2 1.2-4.1A8.5 8.5 0 1 1 21 12Z" stroke-linejoin="round"></path>
                            <path d="M8 11h8M8 15h5" stroke-linecap="round"></path>
                        </svg>
                    </span>
                    <div>
                        <h2 id="asisten-title" class="display text-lg font-semibold tracking-wide">Asisten mobil</h2>
                        <p class="mt-0.5 text-[10px] font-semibold tracking-[0.14em] text-sky-800/80 uppercase">
                            {{ $chatUsesAi ? 'Gemini AI · tetap dibatasi katalog lokal' : 'Offline · aturan lokal dari katalog' }}
                        </p>
                    </div>
                </div>
                <button type="button" data-chatbot-close
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-sky-800 transition hover:bg-sky-100 hover:text-sky-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-500"
                    aria-label="Tutup asisten mobil">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"></path>
                    </svg>
                </button>
            </div>
        </header>

        <div data-chatbot-messages role="log" aria-live="polite" aria-relevant="additions"
            class="chat-scroll min-h-0 flex-1 space-y-3 overflow-y-auto px-4 py-4">
            <div class="max-w-[85%] rounded-2xl rounded-bl-sm border border-sky-200/70 bg-white/70 px-3.5 py-2.5 text-sm leading-relaxed text-sky-800 shadow-sm">
                @if ($onDetailPage)
                    Halo! Saya bisa menjelaskan detail mobil yang sedang Anda lihat. Coba tanyakan spesifikasi, cicilan, atau kondisinya.
                @else
                    Halo! Saya asisten katalog mobil bekas Medan. Tanyakan budget, merek, transmisi, atau minta rekomendasi.
                @endif
            </div>
        </div>

        <div data-chatbot-suggestions class="flex flex-wrap gap-2 px-4 pb-2">
            @foreach ($chatSuggestions as $suggestion)
                <button type="button" data-chatbot-suggestion="{{ $suggestion }}" class="chip-brand min-h-9 px-3 transition hover:border-sky-400 hover:bg-sky-100 hover:text-sky-900">
                    {{ $suggestion }}
                </button>
            @endforeach
        </div>

        <form data-chatbot-form action="{{ route('chatbot.reply') }}" method="POST"
            class="flex items-center gap-2 border-t border-sky-200/70 bg-white/70 px-3 py-3">
            @csrf
            <label for="asisten-message" class="sr-only">Tulis pertanyaan untuk asisten</label>
            <input id="asisten-message" name="message" data-chatbot-input type="text" required maxlength="500"
                autocomplete="off" placeholder="{{ $onDetailPage ? 'Tanya detail mobil ini…' : 'Contoh: SUV matic di bawah 200 juta' }}"
                class="field min-h-11 min-w-0 flex-1 py-2">
            <button type="submit" data-chatbot-send class="btn-gold min-h-11 shrink-0 px-4">Kirim</button>
        </form>
    </section>

    <button type="button" data-chatbot-toggle aria-expanded="false" aria-controls="asisten-panel"
        class="btn-gold group h-16 w-16 rounded-full p-0 shadow-gold">
        <span class="pulse-dot pointer-events-none absolute inset-0 rounded-full" aria-hidden="true"></span>
        <span class="sr-only">Buka asisten mobil</span>
        <svg class="relative h-6 w-6 transition-transform duration-500 ease-lux group-hover:rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 2 1.2-4.1A8.5 8.5 0 1 1 21 12Z" stroke-linejoin="round"></path>
            <path d="M8 11h8M8 15h5" stroke-linecap="round"></path>
        </svg>
    </button>
</div>
