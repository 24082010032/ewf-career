@extends('layouts.dasbor')

@section('title', 'Status Lamaran')

@section('content')
<h1 class="text-3xl font-extrabold text-primary tracking-tight mb-4">Status Lamaran</h1>

<div class="flex flex-wrap gap-2 mb-5">
    @foreach (['' => 'Semua', 'karier' => 'Pekerjaan', 'magang' => 'Magang'] as $key => $teks)
        <a href="{{ route('pelamar.lamaran', $key ? ['kategori' => $key] : []) }}"
           class="rounded-full border px-4 py-2 text-sm font-semibold {{ (string) $kategori === $key ? 'bg-primary text-white border-primary' : 'bg-white text-on-surface-variant border-surface-container' }}">
            {{ $teks }} ({{ $jumlah[$key] }})
        </a>
    @endforeach
</div>

<div class="grid gap-5 md:grid-cols-2 items-start">
    @forelse ($daftar as $lamaran)
        @include('partials.status-lamaran', [
            'lamaran'    => $lamaran,
            'judulKartu' => $lamaran->lowongan?->kategori === 'magang' ? 'Magang' : 'Pekerjaan',
            'detail'     => route('pelamar.lamaran.semua'),
        ])
    @empty
        <section class="md:col-span-2 rounded-2xl bg-white shadow-sm border border-surface-container p-8 text-center">
            <p class="text-on-surface-variant">Belum ada lamaran.</p>
            <a href="{{ route('lowongan') }}" class="inline-block mt-3 text-sm font-bold text-secondary">Lihat lowongan →</a>
        </section>
    @endforelse
</div>
@endsection
