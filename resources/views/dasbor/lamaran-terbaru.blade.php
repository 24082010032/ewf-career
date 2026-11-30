@extends('layouts.dasbor')

@section('title', 'Status Lamaran Terbaru')

@section('content')
<div class="max-w-xl">
    @if ($lamaran)
        @include('partials.status-lamaran', [
            'lamaran'    => $lamaran,
            'judulKartu' => 'Status lamaran terbaru',
            'detail'     => route('pelamar.lamaran.semua'),
        ])
    @else
        <section class="rounded-2xl bg-white shadow-sm border border-surface-container p-8 text-center">
            <span class="material-symbols-outlined text-[40px] text-outline">inbox</span>
            <p class="mt-2 text-on-surface-variant">Belum ada lamaran.</p>
            <a href="{{ route('lowongan') }}" class="inline-block mt-3 text-sm font-bold text-secondary hover:text-primary">Lihat lowongan →</a>
        </section>
    @endif
</div>
@endsection