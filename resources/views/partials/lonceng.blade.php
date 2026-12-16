@if (in_array(auth()->user()->role, ['pelamar', 'hrd']))
    @php
        $baru = auth()->user()->notifikasi()->where('sudah_baca', false)->latest()->get();
        $terbaru = $baru->first();
        $tampil = $terbaru && session('toast_notif') !== $terbaru->id && ! request()->routeIs('notifikasi');
        if ($tampil) session(['toast_notif' => $terbaru->id]);
    @endphp
    <a href="{{ route('notifikasi') }}" class="relative px-2 py-2 text-[#64748B]" aria-label="Notifikasi">
        <span class="material-symbols-outlined">notifications</span>
        @if ($baru->count())
            <span class="absolute right-0 top-0 rounded-full bg-red-600 px-1.5 text-xs font-bold text-white">{{ $baru->count() }}</span>
        @endif
    </a>
    @if ($tampil)
        <a id="toast-notif" href="{{ route('notifikasi') }}#n{{ $terbaru->id }}"
           class="fixed bottom-6 right-6 z-50 block w-80 rounded-xl border border-slate-200 bg-white p-4 shadow-xl">
            <p class="font-bold text-slate-800">{{ $terbaru->judul }}</p>
            <p class="text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($terbaru->isi, 80) }}</p>
        </a>
        <script>setTimeout(() => document.getElementById('toast-notif')?.remove(), 10000);</script>
    @endif
@endif
