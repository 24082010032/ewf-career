@extends('layouts.dasbor')

@section('title', 'Lamaran Saya')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-primary tracking-tight">Lamaran Saya</h1>
    <p class="text-on-surface-variant mt-1">Pantau seluruh riwayat dan tahapan lamaran Anda.</p>
</div>

<div class="space-y-4">
    @forelse ($daftar as $l)
        @php $magang = $l->lowongan?->kategori === 'magang'; @endphp
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 p-5 rounded-2xl bg-white shadow-sm border border-surface-container">
            <span class="w-12 h-12 shrink-0 rounded-xl bg-surface-container grid place-items-center text-primary">
                <span class="material-symbols-outlined">{{ $magang ? 'school' : 'work' }}</span>
            </span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-primary truncate">{{ \App\Support\StatusLamaran::judul($l) }}</p>
                <p class="text-sm text-on-surface-variant">
                    {{ $magang ? 'Program Magang' : 'Lowongan Kerja' }} · Dikirim {{ $l->created_at->copy()->locale('id')->translatedFormat('j F Y') }}
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ \App\Support\StatusLamaran::warna($l->status) }}">
                {{ \App\Support\StatusLamaran::label($l->status) }}
            </span>
            <a href="{{ route('pelamar.lamaran.detail', $l->id) }}" class="shrink-0 px-4 py-2 rounded-lg border border-surface-container font-semibold text-primary hover:bg-surface-container-low transition-colors">Lihat Riwayat</a>
        </div>
    @empty
        <div class="rounded-2xl bg-white shadow-sm border border-surface-container p-8 text-center">
            <span class="material-symbols-outlined text-[40px] text-outline">inbox</span>
            <p class="mt-2 text-on-surface-variant">Belum ada lamaran.</p>
            <a href="{{ route('lowongan') }}" class="inline-block mt-3 text-sm font-bold text-secondary hover:text-primary">Lihat lowongan →</a>
        </div>
    @endforelse
</div>
@endsection