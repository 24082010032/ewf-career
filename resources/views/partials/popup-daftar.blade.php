@guest
<div id="popup-daftar" style="display:none" class="fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white text-center shadow-2xl">
        <div class="bg-[#16294A] px-6 py-8 text-white">
            <span class="material-symbols-outlined" style="font-size:44px;color:#F5B942">work</span>
            <h2 class="mt-2 text-2xl font-extrabold">Tertarik bergabung dengan EWF?</h2>
            <p class="mt-2 text-sm text-slate-200">Buat akun untuk melamar kerja atau program magang.</p>
        </div>
        <div class="space-y-3 p-6">
            <a href="{{ route('register') }}" class="block rounded-xl bg-[#F5B942] px-4 py-3 text-sm font-bold text-[#16294A] transition hover:brightness-95">Daftar sekarang</a>
            <a href="{{ route('login') }}" class="block rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Sudah punya akun? Login</a>
            <button type="button" id="popup-lewati" disabled class="text-sm text-slate-500 underline disabled:no-underline disabled:opacity-60">Lewati dalam 3 detik</button>
        </div>
    </div>
</div>
<script>
(() => {
    const popup = document.getElementById('popup-daftar');
    const tombol = document.getElementById('popup-lewati');

    // Muncul sekali per muat halaman, setelah pengunjung mulai scroll.
    function cek() {
        if (window.scrollY < 250) return;
        window.removeEventListener('scroll', cek);
        popup.style.display = 'flex';

        let sisa = 3;
        const timer = setInterval(() => {
            sisa--;
            tombol.textContent = sisa > 0 ? `Lewati dalam ${sisa} detik` : 'Lewati, lihat-lihat dulu';
            if (sisa <= 0) {
                clearInterval(timer);
                tombol.disabled = false;
            }
        }, 1000);
    }

    window.addEventListener('scroll', cek, { passive: true });
    tombol.onclick = () => popup.style.display = 'none';
})();
</script>
@endguest
