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
        <div id="toast-notif" role="alert" class="fixed right-4 top-20 z-50 w-[22rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl bg-white text-left shadow-2xl" style="animation:masuk .5s ease; border:1px solid #E2E8F0">
            <div class="flex items-center gap-3 px-4 py-3 text-white" style="background:#16294A">
                <span class="material-symbols-outlined" style="color:#F5B942">notifications_active</span>
                <p class="flex-1 text-sm font-bold">Anda menerima {{ $baru->count() }} pesan baru</p>
                <button type="button" aria-label="Tutup" onclick="document.getElementById('toast-notif').remove()" class="text-lg leading-none">&times;</button>
            </div>
            <div class="p-4">
                <p class="text-sm font-bold text-slate-800">{{ $terbaru->judul }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($terbaru->isi, 80) }}</p>
                <a href="{{ route('notifikasi') }}#n{{ $terbaru->id }}" class="mt-3 inline-block rounded-lg px-4 py-2 text-sm font-bold" style="background:#F5B942;color:#16294A">Lihat pesan</a>
            </div>
            <div style="height:4px;background:#F5B942;animation:habis 10s linear forwards"></div>
        </div>
        <style>@keyframes masuk{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:none}}@keyframes habis{from{width:100%}to{width:0}}</style>
        <script>setTimeout(() => document.getElementById('toast-notif')?.remove(), 10000);</script>
    @endif
@endif
