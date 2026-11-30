@if (session('status'))
    <div role="status" class="mb-6 rounded-2xl border border-emerald-300/70 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-900 shadow-sm">
        {{ session('status') }}
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 rounded-2xl border border-rose-300/70 bg-rose-500/15 px-4 py-3 text-sm text-rose-900 shadow-sm">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-2xl border border-rose-300/70 bg-rose-500/15 px-4 py-3 text-sm text-rose-900 shadow-sm">
        <p class="font-semibold">Periksa kembali isian berikut:</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
