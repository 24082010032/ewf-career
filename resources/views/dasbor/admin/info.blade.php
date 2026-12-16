@extends('layouts.dasbor')

@section('content')
<div class="space-y-4">
    <h1 class="text-2xl font-bold text-slate-800">Info ke HRD</h1>
    @if (session('success'))
        <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('admin.info.kirim') }}" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
        @csrf
        <input type="text" name="judul" required maxlength="150" placeholder="Judul (mis. Perbaikan sistem)" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm">
        <textarea name="isi" rows="4" required maxlength="2000" placeholder="Isi info" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm"></textarea>
        <button class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white">Kirim</button>
    </form>
</div>
@endsection
