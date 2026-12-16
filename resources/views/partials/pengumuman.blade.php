@php $daftar = auth()->user()->notifikasi()->latest()->take(5)->get(); @endphp
@foreach (\App\Models\Lamaran::with('lowongan')->where('user_id', auth()->id())->where('status', 'diterima')->get() as $diterima)
    <a href="{{ route('surat.penerimaan', $diterima->id) }}" class="mb-4 block rounded-xl border border-green-300 bg-green-50 p-4 font-semibold text-green-800">Kamu diterima di {{ $diterima->lowongan?->judul }}. Cetak surat penerimaan →</a>
@endforeach
@if ($daftar->isNotEmpty())
    <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 p-4">
        <h2 class="font-bold text-slate-800">Pengumuman</h2>
        @foreach ($daftar as $n)
            <details class="mt-2 rounded-lg bg-white p-3">
                <summary class="cursor-pointer text-sm font-semibold text-slate-700">{{ $n->judul }} · {{ $n->created_at->format('d/m/Y') }}</summary>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $n->isi }}</p>
            </details>
        @endforeach
    </div>
@endif
