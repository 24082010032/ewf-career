@if (auth()->user()?->role !== 'admin')
<style>
    body button, body a[class*="rounded"], body summary { transition: transform .15s ease, box-shadow .2s ease, filter .2s ease; cursor: pointer; }
    body button:not(:disabled):hover, body a[class*="rounded"]:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(22,41,74,.16); filter: brightness(1.06); }
    body button:not(:disabled):active, body a[class*="rounded"]:active { transform: scale(.96); box-shadow: none; }
    body div.rounded-xl.border, body details.rounded-xl { transition: box-shadow .2s ease, border-color .2s ease; }
    body div.rounded-xl.border:hover, body details.rounded-xl:hover { border-color: #93B4E0; box-shadow: 0 10px 24px rgba(22,41,74,.10); }
    body input:focus, body select:focus, body textarea:focus { outline: 2px solid #24466D; outline-offset: 1px; }
    main > * { animation: muncul .35s ease backwards; }
    @keyframes muncul { from { opacity: 0 } to { opacity: 1 } }
    @media (prefers-reduced-motion: reduce) { body * { animation: none !important; transition: none !important; } }
    /* Header dan menu akun tidak ikut bergerak */
    header button, header a, header button:hover, header a:hover { transform: none !important; box-shadow: none !important; }
    html, body { overflow-x: clip; }
    /* Menu akun ringkas */
    #avm-panel { width: 240px; max-width: calc(100vw - 16px); padding: 6px; }
    #avm-panel > div:first-child { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 10px; align-items: center; text-align: left; padding: 10px; }
    #avm-panel > div:first-child > .relative { grid-row: span 2; }
    #avm-panel > div:first-child > p { margin: 0; }
    #avm-panel #avm-err { grid-column: 1 / -1; }
    #avm-panel [data-avatar] { width: 44px; height: 44px; font-size: 18px; }
    #avm-foto-btn + span { width: 20px; height: 20px; }
    #avm-foto-btn + span span { font-size: 12px; }
    #avm-foto-menu { left: 0; transform: none; }
    #avm-panel nav { padding: 0; }
    #avm-panel nav a, #avm-panel nav button { padding-top: 7px; padding-bottom: 7px; }
</style>
@endif
@if (auth()->user()?->role === 'hrd')
<style>
    /* Kepala halaman HRD */
    main .space-y-6 > div:first-child { background: linear-gradient(120deg, #16294A, #2F5A8C); border-radius: 18px; padding: 24px; box-shadow: 0 10px 24px rgba(22,41,74,.18); }
    main .space-y-6 > div:first-child h1 { color: #fff; }
    main .space-y-6 > div:first-child p { color: #D6E2F2; }
    /* Kartu, filter, dan tabel */
    main form.rounded-xl, main .space-y-3 > div.rounded-xl, main .space-y-3 > details.rounded-xl { border-left: 4px solid #2F5A8C; box-shadow: 0 4px 14px rgba(22,41,74,.07); }
    main thead tr, main thead th { background: #E8EFF9; color: #16294A; }
    main tbody tr:hover { background: #F5F8FD; }
</style>
@endif
