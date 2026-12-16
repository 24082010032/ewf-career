@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dokumen Pelamar</h1>
        <p class="text-sm text-slate-500 mt-1">Lihat berkas yang diunggah oleh pelamar.</p>
    </div>

    <form method="GET" action="{{ route('hrd.dokumen') }}"
          class="flex flex-col sm:flex-row gap-3 rounded-xl border border-slate-200 bg-white p-4">
        <input type="text" name="cari" value="{{ $cari }}"
               placeholder="Cari nama, email, no. registrasi, atau lowongan"
               class="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm">
        <select name="kategori" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm">
            <option value="">Semua pelamar</option>
            <option value="karier" @selected($kategori === 'karier')>Pekerja</option>
            <option value="magang" @selected($kategori === 'magang')>Magang</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="space-y-3">
        @forelse ($lamaran as $item)
            <details class="rounded-xl border border-slate-200 bg-white transition hover:border-blue-300 hover:shadow-md">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-4">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $item->user?->name ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $item->no_registrasi }} · {{ $item->lowongan?->judul ?? '-' }}</p>
                    </div>
                    <div class="flex gap-2 text-xs font-semibold">
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600">{{ $item->lowongan?->kategori === 'magang' ? 'Magang' : 'Pekerja' }}</span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-blue-800">{{ $item->dokumen->pluck('jenis')->unique()->count() }}/{{ $item->lowongan?->kategori === 'magang' ? 3 : 4 }} dokumen · Lihat detail</span>
                    </div>
                </summary>
                <div class="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2">
                    @foreach ($jenisList as $key => $label)
                        @continue($item->lowongan?->kategori === 'magang' ? in_array($key, ['ijazah_transkrip', 'sertifikat']) : $key === 'proposal')
                        @php $file = $item->dokumen->firstWhere('jenis', $key); @endphp
                        <div class="rounded-lg border border-slate-200 p-3">
                            <p class="text-sm font-semibold text-slate-700">{{ $label }}</p>
                            @if ($file)
                                <p class="truncate text-xs text-slate-500">{{ $file->nama_file }}</p>
                                <a href="{{ route('hrd.dokumen.lihat', $file->id) }}" target="_blank" class="text-sm font-semibold text-blue-800 hover:underline">Buka file</a>
                            @else
                                <p class="text-xs text-slate-400">Belum diunggah</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </details>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">Belum ada dokumen.</p>
        @endforelse
    </div>

    {{ $lamaran->links() }}
</div>
@endsection
