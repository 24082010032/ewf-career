@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengumuman</h1>
        <p class="text-sm text-slate-500 mt-1">Kirim informasi ke pelamar.</p>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('hrd.pengumuman.kirim') }}" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
        @csrf
        <select name="lowongan_id" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm">
            <option value="">Semua pelamar</option>
            @foreach ($lowongan as $item)
                <option value="{{ $item->id }}" @selected(old('lowongan_id') == $item->id)>Pelamar: {{ $item->judul }}</option>
            @endforeach
        </select>
        <input type="text" name="judul" value="{{ old('judul') }}" maxlength="150" required placeholder="Judul pengumuman"
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm">
        <textarea name="isi" rows="5" maxlength="2000" required placeholder="Isi pengumuman"
                  class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm">{{ old('isi') }}</textarea>
        <button type="submit" class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white">Kirim</button>
    </form>

    <div class="space-y-3">
        <h2 class="font-bold text-slate-800">Riwayat terakhir</h2>
        @forelse ($riwayat as $item)
            <details class="rounded-xl border border-slate-200 bg-white p-4 transition hover:shadow-md">
                <summary class="cursor-pointer text-sm font-semibold text-slate-700">{{ $item->judul }} · {{ $item->penerima }} penerima</summary>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $item->isi }}</p>
            </details>
        @empty
            <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
        @endforelse
    </div>
</div>
@endsection
