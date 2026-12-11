{{-- Panel kontak rekrutmen. Buka lewat tombol dengan atribut data-kontak-buka. --}}
@php
    // Ubah kontak di sini saja
    $waNomor   = '6289673014646';
    $waTampil  = '0896-7301-4646';
    $waPesan   = 'Halo, saya ingin bertanya tentang rekrutmen EWF CAREER.';
    $waLink    = 'https://wa.me/' . $waNomor . '?text=' . rawurlencode($waPesan);
    $igUser    = 'galerimagang.id';
    $igLink    = 'https://www.instagram.com/' . $igUser;
    $ttUser    = 'galeriamagang.id';
    $ttLink    = 'https://www.tiktok.com/@' . $ttUser;
    $jamBalas  = 'Senin - Jumat, 08.00 - 17.00';
@endphp

<div id="kontak-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="kontak-judul">
    <div class="absolute inset-0 bg-primary/60 backdrop-blur-sm" data-kontak-tutup></div>

    <div class="relative w-full max-w-md rounded-3xl bg-white shadow-2xl p-6 sm:p-7">
        <button type="button" data-kontak-tutup class="absolute right-4 top-4 w-9 h-9 rounded-full hover:bg-surface-container-low grid place-items-center" aria-label="Tutup">
            <span class="material-symbols-outlined">close</span>
        </button>

        <h3 id="kontak-judul" class="text-2xl font-extrabold text-primary pr-10">Hubungi Tim Rekrutmen</h3>
        <p class="text-on-surface-variant mt-1">Pilih cara yang paling nyaman untukmu.</p>

        <div class="mt-5 space-y-3">
            {{-- WhatsApp --}}
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-3 rounded-2xl border border-surface-container hover:bg-surface-container-low transition-colors">
                <span class="w-11 h-11 shrink-0 rounded-full bg-[#25D366] text-white grid place-items-center">
                    <span class="material-symbols-outlined fill text-[24px]">chat</span>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-primary">WhatsApp</span>
                    <span class="block text-sm text-on-surface-variant">{{ $waTampil }} &middot; Chat langsung</span>
                </span>
                <span class="material-symbols-outlined text-outline">arrow_forward</span>
            </a>

            {{-- Instagram --}}
            <a href="{{ $igLink }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-3 rounded-2xl border border-surface-container hover:bg-surface-container-low transition-colors">
                <span class="w-11 h-11 shrink-0 rounded-full bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 text-white grid place-items-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-primary">Instagram</span>
                    <span class="block text-sm text-on-surface-variant">&#64;{{ $igUser }}</span>
                </span>
                <span class="material-symbols-outlined text-outline">arrow_forward</span>
            </a>

            {{-- TikTok --}}
            <a href="{{ $ttLink }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-3 rounded-2xl border border-surface-container hover:bg-surface-container-low transition-colors">
                <span class="w-11 h-11 shrink-0 rounded-full bg-black text-white grid place-items-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M16.6 3c.3 2.4 1.7 4 4 4.2v3.1c-1.5.1-2.9-.4-4-1.1v6.3c0 3.5-2.4 6.1-5.7 6.1-3.1 0-5.6-2.4-5.6-5.5 0-3.4 2.9-5.9 6.2-5.4v3.2c-1.6-.5-3 .6-3 2.1 0 1.2.9 2.2 2.2 2.2 1.4 0 2.2-1 2.2-2.4V3h3.7z"/>
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-primary">TikTok</span>
                    <span class="block text-sm text-on-surface-variant">&#64;{{ $ttUser }}</span>
                </span>
                <span class="material-symbols-outlined text-outline">arrow_forward</span>
            </a>
        </div>

        <p class="mt-5 flex items-center gap-2 text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-[20px] text-secondary">schedule</span>
            Dibalas pada {{ $jamBalas }}
        </p>

        <div class="mt-3 p-3 rounded-xl bg-tertiary-fixed/30 flex items-start gap-2 text-sm text-primary">
            <span class="material-symbols-outlined fill text-[20px] text-on-tertiary-container shrink-0">warning</span>
            <span><strong>Waspada penipuan.</strong> Kami tidak pernah meminta biaya lewat chat.</span>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var modal = document.getElementById('kontak-modal');
        if (!modal) return;

        function buka() {
            modal.classList.remove('hidden'); modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function tutup() {
            modal.classList.add('hidden'); modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-kontak-buka]').forEach(function (b) { b.addEventListener('click', buka); });
        modal.querySelectorAll('[data-kontak-tutup]').forEach(function (b) { b.addEventListener('click', tutup); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup();
        });
    })();
</script>
@endpush