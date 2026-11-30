@extends('layouts.app')

@section('title', 'SPARQL explorer — '.$endpoint['label'])
@section('meta-description', 'Jalankan query SPARQL 1.1 terhadap '.$endpoint['label'].' dari konsol SPARQL TUBESWS.')

@section('konten')
    @php
        $local = function (string $iri): string {
            if ($iri === '') {
                return '';
            }

            return str_contains($iri, '#') ? substr($iri, strrpos($iri, '#') + 1) : basename($iri);
        };
    @endphp

    <nav aria-label="Breadcrumb" class="text-sm text-sky-700">
        <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('beranda') }}" class="hover:text-sky-800">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('semantik.index') }}" class="hover:text-sky-800">Web semantik</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-sky-800">SPARQL</li>
        </ol>
    </nav>

    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="display text-3xl font-semibold text-sky-950 sm:text-4xl">SPARQL explorer</h1>
            <p class="prose-note mt-1 max-w-3xl">
                Query dikirim apa adanya ke <span class="font-mono text-xs">{{ $endpoint['url'] }}</span>.
                Dukungan SELECT, ASK, dan CONSTRUCT mengikuti kemampuan endpoint yang dipilih.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('semantik.index') }}" class="btn-secondary">Struktur dataset</a>
            <a href="{{ route('semantik.ontology') }}" class="btn-ghost">Ontologi</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div class="space-y-6">
            <form method="GET" action="{{ route('semantik.sparql') }}" class="card p-5">
                <div>
                    <label for="endpoint" class="text-sm font-bold text-sky-950">Endpoint</label>
                    <select id="endpoint" name="endpoint"
                        class="field mt-2 w-full bg-white/75 focus:border-sky-400/70 focus:ring-sky-200">
                        @foreach ($endpoints as $option)
                            <option value="{{ $option['key'] }}" @selected($option['key'] === $endpointKey)>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-sky-700">{{ $endpoint['description'] }}</p>
                </div>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-2">
                    <label for="query" class="text-sm font-bold text-sky-950">Query</label>
                    <span class="text-xs text-sky-700">Ctrl/Cmd + Enter untuk menjalankan</span>
                </div>
                <textarea id="query" name="query" rows="14" spellcheck="false"
                    class="mt-2 w-full rounded-xl border border-sky-300/70 bg-sky-700 p-4 font-mono text-xs leading-relaxed text-sky-950 placeholder:text-sky-500 focus:border-sky-400/70 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                    placeholder="SELECT * WHERE { ?s ?p ?o } LIMIT 10">{{ $query }}</textarea>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="submit" class="btn-primary">Jalankan query</button>
                    <a href="{{ route('semantik.sparql') }}" class="btn-secondary">Kosongkan</a>
                    @if ($query !== '')
                        <a href="{{ route('semantik.sparql.query', ['query' => $query, 'endpoint' => $endpointKey]) }}" class="btn-ghost" target="_blank" rel="noopener">Buka JSON mentah</a>
                    @endif
                </div>
            </form>

            @if ($error)
                <div role="alert" class="rounded-2xl border border-rose-300/70 bg-rose-500/15 p-5">
                    <p class="text-sm font-bold text-rose-900">Query gagal</p>
                    <pre class="mt-2 overflow-x-auto rounded-xl bg-white/70 p-3 font-mono text-xs whitespace-pre-wrap text-rose-900">{{ $error }}</pre>
                </div>
            @elseif ($result)
                <section class="card overflow-hidden" aria-labelledby="hasil-heading">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sky-200/70 px-5 py-4">
                        <div>
                            <h2 id="hasil-heading" class="text-lg font-bold tracking-tight text-sky-950">Hasil</h2>
                            <p class="prose-note mt-1">Bentuk hasil: <span class="font-mono text-xs">{{ strtoupper($result->kind) }}</span></p>
                        </div>
                        @if ($result->kind === 'select')
                            <span class="chip-brand">{{ number_format($result->rowCount()) }} baris</span>
                        @endif
                    </div>

                    @if ($result->kind === 'ask')
                        <div class="p-5">
                            <p class="text-sm text-sky-700">Jawaban endpoint:</p>
                            <p class="mt-2 inline-flex rounded-xl px-4 py-2 text-lg font-bold {{ $result->boolean ? 'bg-emerald-500/15 text-emerald-800' : 'bg-rose-500/15 text-rose-800' }}">
                                {{ $result->boolean ? 'true' : 'false' }}
                            </p>
                        </div>
                    @elseif ($result->kind === 'construct')
                        <div class="p-5">
                            <p class="prose-note">Graf hasil (Turtle):</p>
                            <pre class="mt-2 max-h-[32rem] overflow-auto rounded-xl bg-sky-700 p-4 font-mono text-xs whitespace-pre text-sky-950">{{ $result->turtle }}</pre>
                        </div>
                    @else
                        <div class="max-h-[36rem] overflow-auto">
                            <table class="min-w-full divide-y divide-sky-200/70 text-left text-xs">
                                <caption class="sr-only">Hasil SELECT</caption>
                                <thead class="sticky top-0 bg-white/70 text-[11px] tracking-wide text-sky-700 uppercase">
                                    <tr>
                                        @foreach ($result->variables as $variable)
                                            <th scope="col" class="px-4 py-2.5 font-semibold">?{{ $variable }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sky-200/70 bg-white/75">
                                    @forelse ($result->rows as $row)
                                        <tr class="align-top hover:bg-sky-100">
                                            @foreach ($result->variables as $variable)
                                                @php $term = $row[$variable] ?? null; @endphp
                                                <td class="px-4 py-2">
                                                    @if ($term === null)
                                                        <span class="text-sky-700">—</span>
                                                    @elseif (($term['type'] ?? '') === 'uri')
                                                        @if (str_starts_with($term['value'], (string) config('fuseki.namespace')) && str_starts_with($local($term['value']), 'Mobil_'))
                                                            <a href="{{ route('semantik.show', ['car' => $local($term['value'])]) }}" class="font-mono text-sky-800 hover:underline">{{ $local($term['value']) }}</a>
                                                        @else
                                                            <span class="font-mono text-sky-800" title="{{ $term['value'] }}">{{ $local($term['value']) }}</span>
                                                        @endif
                                                    @else
                                                        <span class="break-words text-sky-800">{{ $term['value'] }}</span>
                                                        @if (filled($term['datatype'] ?? null))
                                                            <span class="mt-0.5 block font-mono text-[11px] text-sky-700">{{ $local($term['datatype']) }}</span>
                                                        @elseif (filled($term['lang'] ?? null))
                                                            <span class="mt-0.5 block font-mono text-[11px] text-sky-700">lang: {{ $term['lang'] }}</span>
                                                        @endif
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ max(count($result->variables), 1) }}" class="px-4 py-8 text-center text-sky-700">
                                                Query berhasil, tetapi tidak ada baris yang cocok.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endif

            <section class="card p-5" aria-labelledby="contoh-heading">
                <h2 id="contoh-heading" class="text-lg font-bold tracking-tight text-sky-950">Contoh query</h2>
                <p class="prose-note mt-1">Contoh mengikuti endpoint yang sedang dipilih. Klik “Jalankan contoh ini” untuk memuat sekaligus menjalankannya.</p>

                <div class="mt-4 space-y-2">
                    @foreach ($examples as $example)
                        <details class="group rounded-xl border border-sky-200/70 bg-white/75">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3">
                                <span>
                                    <span class="block text-sm font-semibold text-sky-900">{{ $example['title'] }}</span>
                                    <span class="mt-0.5 block text-xs text-sky-700">{{ $example['description'] }}</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-sky-700 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </summary>
                            <div class="border-t border-sky-200/70 p-4">
                                <pre class="overflow-x-auto rounded-xl bg-sky-700 p-3 font-mono text-[11px] leading-relaxed text-sky-950">{{ $example['query'] }}</pre>
                                <form method="GET" action="{{ route('semantik.sparql') }}" class="mt-3">
                                    <input type="hidden" name="endpoint" value="{{ $endpointKey }}">
                                    <input type="hidden" name="query" value="{{ $example['query'] }}">
                                    <button type="submit" class="btn-secondary">Jalankan contoh ini</button>
                                </form>
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="space-y-5">
            <section class="card p-5" aria-labelledby="endpoint-heading">
                <h2 id="endpoint-heading" class="text-base font-bold text-sky-950">Endpoint aktif</h2>
                <dl class="mt-3 space-y-3 text-xs">
                    <div>
                        <dt class="text-sky-700">Nama</dt>
                        <dd class="font-medium text-sky-900">{{ $endpoint['label'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sky-700">Query (GET/POST)</dt>
                        <dd class="font-mono break-all text-sky-900">{{ $endpoint['url'] }}</dd>
                    </div>
                    @if ($endpointKey !== 'lokal')
                        <div>
                            <dt class="text-sky-700">Dataset lokal</dt>
                            <dd class="font-mono break-all text-sky-900">{{ $dataset['name'] }} · {{ $dataset['query'] }}</dd>
                        </div>
                    @endif
                </dl>

                <p class="mt-4 text-xs text-sky-700">Akses langsung dari terminal:</p>
                <pre class="mt-2 overflow-x-auto rounded-xl bg-sky-700 p-3 font-mono text-[10px] text-sky-950"><code>curl -G -s "{{ $endpoint['url'] }}" \
  --data-urlencode "query=SELECT * WHERE { ?s ?p ?o } LIMIT 5" \
  -H "Accept: application/sparql-results+json" \
  -H "User-Agent: TUBESWS/1.0"</code></pre>
            </section>

            <section class="card p-5" aria-labelledby="tips-heading">
                <h2 id="tips-heading" class="text-base font-bold text-sky-950">Tips</h2>
                <ul class="mt-3 space-y-2 text-sm text-sky-700">
                    <li>Gunakan prefiks <span class="font-mono text-xs">mb:</span> untuk namespace ontologi lokal.</li>
                    <li>Hanya endpoint yang terdaftar di <span class="font-mono text-xs">config/sparql.php</span> yang bisa dipilih.</li>
                    <li>Query ke Wikidata/DBpedia memakai data publik di luar dataset lokal.</li>
                    <li>Batasi hasil dengan <span class="font-mono text-xs">LIMIT</span> saat eksplorasi.</li>
                    <li>Query bersifat read-only; endpoint update tidak diekspos ke halaman ini.</li>
                </ul>
            </section>
        </div>
    </div>
@endsection
