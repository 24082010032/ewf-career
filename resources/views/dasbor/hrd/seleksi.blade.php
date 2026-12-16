@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Seleksi &amp; Status</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau dan ubah tahapan setiap lamaran.</p>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
        @foreach (\App\Models\Lamaran::STATUS as $key => $label)
            <a href="{{ route('hrd.seleksi', $status === $key ? [] : ['status' => $key]) }}"
               class="rounded-xl border p-4 transition hover:-translate-y-0.5 hover:shadow-md {{ $status === $key ? 'border-blue-800 bg-blue-50' : 'border-slate-200 bg-white' }}">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="text-2xl font-bold text-slate-800">{{ $jumlah[$key] ?? 0 }}</p>
            </a>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse ($lamaran as $item)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:shadow-md">
                <div>
                    <p class="font-semibold text-slate-800">{{ $item->user?->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $item->no_registrasi }} · {{ $item->lowongan?->judul ?? '-' }}</p>
                    <a href="{{ route('hrd.pelamar.detail', $item->id) }}" class="text-sm font-semibold text-blue-800 hover:underline">Lihat detail</a>
                </div>
                @php $r = $item->rekomendasi(); @endphp
                <div class="w-full text-sm text-slate-600">
                    @if ($item->semester || $item->durasi_magang) <p>Semester: {{ $item->semester ?? '-' }} · Durasi: {{ $item->durasi_magang ?? '-' }}</p> @endif
                    @if ($item->gaji_harapan) <p>Gaji diharapkan: {{ $item->gaji_harapan }}</p> @endif
                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $r['kurang'] ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                        {{ $r['kurang'] ? 'Berkas kurang: '.implode(', ', $r['kurang']) : 'Berkas lengkap' }}
                    </span>
                    @if ($item->wawancara) <p>Wawancara {{ $item->wawancara->media }}: {{ $item->wawancara->waktu?->format('d/m/Y H:i') }} · {{ $item->wawancara->link_atau_ruang }}</p> @endif
                    @if (in_array($item->status, ['lolos_administrasi', 'tahap_seleksi']))
                        <details class="mt-2">
                            <summary class="cursor-pointer font-semibold text-blue-800">Jadwalkan wawancara</summary>
                            <form method="POST" action="{{ route('hrd.seleksi.jadwal', $item->id) }}" class="mt-2 grid gap-2 md:grid-cols-4">
                                @csrf
                                <select name="media" class="rounded-lg border border-slate-300 px-3 py-2"><option>Online</option><option>Di Kantor</option></select>
                                <input type="datetime-local" name="waktu" required class="rounded-lg border border-slate-300 px-3 py-2">
                                <input type="text" name="link_atau_ruang" required placeholder="Link Zoom / alamat kantor" class="rounded-lg border border-slate-300 px-3 py-2">
                                <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white">Kirim jadwal</button>
                            </form>
                        </details>
                    @endif
                </div>
                @php
                    $tombol = match ($item->status) {
                        'menunggu', 'ditinjau' => ['lolos_administrasi' => 'Loloskan', 'tidak_lolos' => 'Tolak'],
                        'lolos_administrasi', 'tahap_seleksi' => ['diterima' => 'Diterima', 'tidak_lolos' => 'Tidak Lolos'],
                        default => [],
                    };
                @endphp
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-slate-500">{{ $item->statusLabel() }}</span>
                    @foreach ($tombol as $nilai => $teks)
                        <form method="POST" action="{{ route('hrd.seleksi.ubah', $item->id) }}"
                              onsubmit="return confirm('Yakin pilih {{ $teks }} untuk pelamar ini? Pelamar akan diberi tahu.')">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $nilai }}">
                            <button class="rounded-lg px-4 py-2 text-sm font-semibold text-white {{ $nilai === 'tidak_lolos' ? 'bg-red-700' : 'bg-green-700' }}">{{ $teks }}</button>
                        </form>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">Belum ada lamaran.</p>
        @endforelse
    </div>

    {{ $lamaran->links() }}
</div>
@endsection
