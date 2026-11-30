@php
    $u    = auth()->user();
    $foto = $u->fotoUrl();
@endphp

@once
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    /* Bingkai crop berbentuk lingkaran */
    #avm-modal .cropper-view-box, #avm-modal .cropper-face { border-radius: 50%; }
    #avm-modal .cropper-view-box { outline: 0; box-shadow: 0 0 0 2px #fff; }
</style>
@endonce

<div class="relative" id="avm">
    {{-- Avatar kecil di navbar/header --}}
    <button type="button" id="avm-btn" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun"
            class="block rounded-full ring-2 ring-transparent hover:ring-surface-container focus:outline-none focus:ring-primary/40 transition">
        <span data-avatar class="relative w-10 h-10 rounded-full bg-primary text-white grid place-items-center font-bold overflow-hidden">
            <img data-avatar-img src="{{ $foto }}" alt="" class="absolute inset-0 w-full h-full object-cover {{ $foto ? '' : 'hidden' }}">
            <span data-avatar-ini class="{{ $foto ? 'hidden' : '' }}">{{ $u->inisial() }}</span>
        </span>
    </button>

    {{-- Popup profil --}}
    <div id="avm-panel" class="hidden absolute right-0 top-full mt-2 w-[272px] rounded-2xl bg-white shadow-xl border border-surface-container p-2 z-50">
        <div class="rounded-xl bg-surface-container-low px-4 py-5 text-center">
            <div class="relative inline-block">
                <button type="button" id="avm-foto-btn" aria-label="Ubah foto profil"
                        class="block rounded-full focus:outline-none focus:ring-2 focus:ring-primary">
                    <span data-avatar class="relative w-[72px] h-[72px] rounded-full bg-primary text-white grid place-items-center text-3xl font-bold overflow-hidden">
                        <img data-avatar-img src="{{ $foto }}" alt="" class="absolute inset-0 w-full h-full object-cover {{ $foto ? '' : 'hidden' }}">
                        <span data-avatar-ini class="{{ $foto ? 'hidden' : '' }}">{{ $u->inisial() }}</span>
                    </span>
                </button>
                <span class="absolute -bottom-0.5 -right-0.5 w-7 h-7 rounded-full bg-white border border-surface-container grid place-items-center text-primary shadow pointer-events-none">
                    <span class="material-symbols-outlined text-[16px]">photo_camera</span>
                </span>

                {{-- Menu kecil saat foto diklik --}}
                <div id="avm-foto-menu" class="hidden absolute left-1/2 -translate-x-1/2 top-full mt-2 w-44 rounded-xl bg-white shadow-lg border border-surface-container text-left text-sm py-1 z-10">
                    <button type="button" id="avm-ganti" class="w-full flex items-center gap-2 px-3 py-2 hover:bg-surface-container-low text-on-surface">
                        <span class="material-symbols-outlined text-[18px]">upload</span>
                        <span id="avm-ganti-label">{{ $foto ? 'Ganti foto' : 'Tambah foto' }}</span>
                    </button>
                    <button type="button" id="avm-hapus" class="{{ $foto ? '' : 'hidden' }} w-full flex items-center gap-2 px-3 py-2 hover:bg-error-container/60 text-on-tertiary-container">
                        <span class="material-symbols-outlined text-[18px]">delete</span> Hapus foto
                    </button>
                </div>
            </div>

            <p class="mt-3 font-bold text-primary">{{ $u->namaDepan() }}</p>
            <p class="text-xs text-on-surface-variant truncate" title="{{ $u->email }}">{{ $u->email }}</p>
            <p id="avm-err" class="hidden mt-2 text-xs text-error"></p>
        </div>

        <nav class="mt-1 py-1 text-sm">
            <a href="{{ route('profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant">person</span> Profil Saya
            </a>
            @if ($u->isPelamar())
                <a href="{{ route('pelamar.lamaran.semua') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant">description</span> Lamaran Saya
                </a>
                <a href="{{ route('pelamar.lamaran') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant">fact_check</span> Status Seleksi
                </a>
            @endif
            <div class="my-1 border-t border-surface-container"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-tertiary-container font-semibold hover:bg-error-container/60">
                    <span class="material-symbols-outlined text-[20px]">logout</span> Keluar
                </button>
            </form>
        </nav>
    </div>

    <input type="file" id="avm-file" accept="image/jpeg,image/png,image/webp" class="hidden">
</div>

{{-- Modal crop (dipindah ke <body> lewat JS agar tidak terjebak di dalam header) --}}
<div id="avm-modal" class="hidden fixed inset-0 z-[100] bg-black/60 place-items-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl p-5">
        <h3 class="font-bold text-primary text-lg">Atur foto profil</h3>
        <p class="text-sm text-on-surface-variant mt-0.5">Geser dan zoom agar pas di dalam lingkaran.</p>

        <div class="mt-4 w-full h-72 bg-surface-container-low rounded-xl overflow-hidden">
            <img id="avm-crop-img" alt="" class="block max-w-full">
        </div>

        <div class="mt-4 flex items-center gap-3">
            <span class="material-symbols-outlined text-outline text-[20px]">remove</span>
            <input id="avm-zoom" type="range" min="0" max="100" value="0" class="flex-1 accent-primary" aria-label="Zoom">
            <span class="material-symbols-outlined text-outline text-[20px]">add</span>
        </div>

        <p id="avm-modal-err" class="hidden mt-3 text-sm text-error"></p>

        <div class="mt-5 flex justify-end gap-2">
            <button type="button" id="avm-batal" class="px-4 py-2 rounded-lg text-on-surface-variant font-semibold hover:bg-surface-container-low">Batal</button>
            <button type="button" id="avm-simpan" class="px-5 py-2 rounded-lg bg-primary text-white font-semibold hover:bg-primary-container transition-colors disabled:opacity-60">Simpan</button>
        </div>
    </div>
</div>

@once
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
(function () {
    var $ = function (id) { return document.getElementById(id); };
    var wrap = $('avm'), btn = $('avm-btn'), panel = $('avm-panel'),
        fbtn = $('avm-foto-btn'), fmenu = $('avm-foto-menu'), file = $('avm-file'),
        modal = $('avm-modal'), img = $('avm-crop-img'), zoom = $('avm-zoom'),
        err = $('avm-err'), merr = $('avm-modal-err'),
        simpan = $('avm-simpan'), batal = $('avm-batal'),
        ganti = $('avm-ganti'), hapus = $('avm-hapus'), gantiLabel = $('avm-ganti-label');
    if (!wrap) return;

    var cropper = null, base = 1, objUrl = null;
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var URL_SIMPAN = "{{ route('profil.foto.simpan') }}";
    var URL_HAPUS  = "{{ route('profil.foto.hapus') }}";

    document.body.appendChild(modal);

    function pesan(el, teks) {
        if (!teks) { el.classList.add('hidden'); return; }
        el.textContent = teks; el.classList.remove('hidden');
    }
    function bukaPanel(b) {
        panel.classList.toggle('hidden', !b);
        btn.setAttribute('aria-expanded', b ? 'true' : 'false');
        if (!b) fmenu.classList.add('hidden');
    }
    function modalTerbuka() { return !modal.classList.contains('hidden'); }

    function tutupModal() {
        modal.classList.add('hidden'); modal.classList.remove('grid');
        if (cropper) { cropper.destroy(); cropper = null; }
        if (objUrl) { URL.revokeObjectURL(objUrl); objUrl = null; }
        img.removeAttribute('src'); file.value = '';
        simpan.disabled = false; simpan.textContent = 'Simpan'; pesan(merr, '');
    }

    // Terapkan foto (atau null) ke semua avatar di halaman
    function setFoto(url) {
        document.querySelectorAll('[data-avatar]').forEach(function (el) {
            var im = el.querySelector('[data-avatar-img]'), ini = el.querySelector('[data-avatar-ini]');
            if (url) { im.src = url; im.classList.remove('hidden'); ini.classList.add('hidden'); }
            else { im.removeAttribute('src'); im.classList.add('hidden'); ini.classList.remove('hidden'); }
        });
        gantiLabel.textContent = url ? 'Ganti foto' : 'Tambah foto';
        hapus.classList.toggle('hidden', !url);
    }

    function bacaJson(r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); }
    function galat(res) {
        var j = res.j || {};
        return (j.errors && j.errors.foto && j.errors.foto[0]) || j.message || 'Terjadi kesalahan. Coba lagi.';
    }

    // Buka/tutup popup
    btn.addEventListener('click', function () { bukaPanel(panel.classList.contains('hidden')); });
    document.addEventListener('click', function (e) {
        if (!panel.classList.contains('hidden') && !wrap.contains(e.target) && !modal.contains(e.target)) bukaPanel(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (modalTerbuka()) tutupModal(); else bukaPanel(false);
    });

    // Klik foto -> menu kecil
    fbtn.addEventListener('click', function () { fmenu.classList.toggle('hidden'); });
    ganti.addEventListener('click', function () { fmenu.classList.add('hidden'); file.value = ''; file.click(); });

    // Pilih file -> modal crop
    file.addEventListener('change', function () {
        var f = file.files[0];
        if (!f) return;
        pesan(err, '');
        if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) { pesan(err, 'Format foto harus JPG, PNG, atau WebP.'); file.value = ''; return; }
        if (f.size > 5 * 1024 * 1024) { pesan(err, 'Ukuran file maksimal 5 MB.'); file.value = ''; return; }

        objUrl = URL.createObjectURL(f);
        modal.classList.remove('hidden'); modal.classList.add('grid');
        img.onload = function () {
            if (cropper) cropper.destroy();
            cropper = new Cropper(img, {
                aspectRatio: 1, viewMode: 1, dragMode: 'move', autoCropArea: 0.9,
                cropBoxMovable: false, cropBoxResizable: false, guides: false, center: false,
                highlight: false, background: false, toggleDragModeOnDblclick: false,
                ready: function () {
                    var d = cropper.getImageData();
                    base = d.width / d.naturalWidth; zoom.value = 0;
                },
                zoom: function (e) {
                    if (e.detail.ratio < base - 0.001 || e.detail.ratio > base * 4) { e.preventDefault(); return; }
                    zoom.value = Math.max(0, Math.min(100, (e.detail.ratio / base - 1) / 3 * 100));
                }
            });
        };
        img.src = objUrl;
    });

    zoom.addEventListener('input', function () {
        if (cropper) cropper.zoomTo(base * (1 + zoom.value / 100 * 3));
    });
    batal.addEventListener('click', tutupModal);

    // Simpan hasil crop
    simpan.addEventListener('click', function () {
        if (!cropper) return;
        var canvas = cropper.getCroppedCanvas({ width: 400, height: 400, fillColor: '#fff', imageSmoothingQuality: 'high' });
        if (!canvas) return;
        simpan.disabled = true; simpan.textContent = 'Menyimpan...'; pesan(merr, '');

        canvas.toBlob(function (blob) {
            var fd = new FormData();
            fd.append('foto', blob, 'foto.jpg');
            fetch(URL_SIMPAN, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: fd, credentials: 'same-origin' })
                .then(bacaJson)
                .then(function (res) {
                    if (res.ok && res.j.url) { setFoto(res.j.url); tutupModal(); }
                    else { pesan(merr, galat(res)); simpan.disabled = false; simpan.textContent = 'Simpan'; }
                })
                .catch(function () { pesan(merr, 'Gagal menghubungi server.'); simpan.disabled = false; simpan.textContent = 'Simpan'; });
        }, 'image/jpeg', 0.9);
    });

    // Hapus foto (pakai konfirmasi)
    hapus.addEventListener('click', function () {
        fmenu.classList.add('hidden');
        if (!window.confirm('Hapus foto profil?')) return;
        fetch(URL_HAPUS, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(bacaJson)
            .then(function (res) { if (res.ok) setFoto(null); else pesan(err, galat(res)); })
            .catch(function () { pesan(err, 'Gagal menghubungi server.'); });
    });
})();
</script>
@endonce