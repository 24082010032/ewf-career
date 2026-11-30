@extends('layouts.dasbor')

@section('title', 'Riwayat Lamaran')

@section('content')
<div class="max-w-xl">
    <a href="{{ route('pelamar.lamaran.semua') }}" class="inline-flex items-center gap-1 mb-4 text-sm font-semibold text-secondary hover:text-primary">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Lamaran Saya
    </a>

    @include('partials.status-lamaran', [
        'lamaran'    => $lamaran,
        'judulKartu' => 'Riwayat lamaran',
    ])
</div>
@endsection