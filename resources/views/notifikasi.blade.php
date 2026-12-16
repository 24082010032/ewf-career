@extends('layouts.dasbor')

@section('content')
<div class="space-y-3">
    <h1 class="text-2xl font-bold text-slate-800">Notifikasi</h1>
    @forelse ($daftar as $n)
        <div id="n{{ $n->id }}" class="rounded-xl border bg-white p-4 target:border-blue-800 {{ $n->sudah_baca ? 'border-slate-200' : 'border-blue-300' }}">
            <p class="font-semibold text-slate-800">{{ $n->judul }}</p>
            <p class="whitespace-pre-line text-sm text-slate-600">{{ $n->isi }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $n->created_at->format('d/m/Y H:i') }}</p>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada notifikasi.</p>
    @endforelse
    {{ $daftar->links() }}
</div>
@endsection
