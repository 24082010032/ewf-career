@php
    $tahap = \App\Support\StatusLamaran::garisWaktu($lamaran->status, $lamaran->created_at);
    $titik = [
        'selesai'  => 'border-2 border-secondary bg-white',
        'berjalan' => 'bg-primary ring-[3px] ring-surface-container',
        'belum'    => 'border-2 border-outline/40 bg-white',
        'ditolak'  => 'bg-error ring-[3px] ring-error-container',
    ];
@endphp

<section class="rounded-2xl bg-white shadow-sm border border-surface-container overflow-hidden">
    <div class="flex items-start justify-between gap-4 p-6 border-b border-surface-container">
        <div class="min-w-0">
            <h2 class="text-lg font-bold text-primary">{{ $judulKartu }}</h2>
            <p class="text-sm text-on-surface-variant mt-0.5 truncate">{{ \App\Support\StatusLamaran::judul($lamaran) }}</p>
        </div>
        @isset($detail)
            <a href="{{ $detail }}" class="shrink-0 text-sm font-bold text-secondary hover:text-primary">Detail</a>
        @endisset
    </div>

    <div class="p-6">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ \App\Support\StatusLamaran::warna($lamaran->status) }}">
            {{ \App\Support\StatusLamaran::label($lamaran->status) }}
        </span>

        <ol class="mt-5">
            @foreach ($tahap as [$judul, $keadaan, $ket])
                <li class="relative flex gap-4 pb-6 last:pb-0">
                    @if (! $loop->last)
                        <span class="absolute left-[10px] top-6 -bottom-1 w-px bg-surface-container-high"></span>
                    @endif
                    <span class="relative mt-1 w-5 h-5 shrink-0 grid place-items-center">
                        <span class="w-3.5 h-3.5 rounded-full {{ $titik[$keadaan] }}"></span>
                    </span>
                    <div>
                        <p class="font-semibold {{ $keadaan === 'belum' ? 'text-outline' : 'text-primary' }}">{{ $judul }}</p>
                        <p class="text-sm text-on-surface-variant">{{ $ket }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>