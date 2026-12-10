@extends('layouts.dasbor')

@section('title', 'Kelola Akun')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-primary tracking-tight">Kelola Akun</h1>
    <p class="text-on-surface-variant mt-1">Kelola seluruh akun Admin, HRD, dan Pelamar EWF CAREER.</p>
</div>

{{-- Notifikasi --}}
@if (session('success'))
    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
        {{ session('error') }}
    </div>
@endif

{{-- Ringkasan akun --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach ([
        ['group', 'Total Akun', $totalAkun],
        ['admin_panel_settings', 'Admin', $totalAdmin],
        ['badge', 'HRD', $totalHrd],
        ['person', 'Pelamar', $totalPelamar],
    ] as [$ikon, $label, $jumlah])
        <div class="p-5 rounded-2xl bg-white shadow-sm border border-surface-container">
            <span class="w-10 h-10 rounded-xl bg-surface-container grid place-items-center text-primary mb-3">
                <span class="material-symbols-outlined">{{ $ikon }}</span>
            </span>
            <div class="text-3xl font-extrabold text-primary leading-none">{{ $jumlah }}</div>
            <div class="text-xs text-on-surface-variant mt-1">{{ $label }}</div>
        </div>
    @endforeach
</div>

{{-- Pencarian dan filter --}}
<section class="p-5 rounded-2xl bg-white shadow-sm border border-surface-container mb-6">
    <form action="{{ route('admin.akun') }}" method="GET"
          class="flex flex-col md:flex-row gap-3">

        <div class="flex-1">
            <label class="block text-xs font-semibold text-on-surface-variant mb-2">
                Cari Akun
            </label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline">search</span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau email..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-surface-container text-sm focus:ring-2 focus:ring-secondary focus:outline-none">
            </div>
        </div>

        <div class="md:w-52">
            <label class="block text-xs font-semibold text-on-surface-variant mb-2">
                Filter Role
            </label>
            <select name="role"
                    class="w-full px-3 py-2.5 rounded-xl border border-surface-container text-sm bg-white focus:ring-2 focus:ring-secondary focus:outline-none">
                <option value="">Semua Role</option>
                <option value="admin" {{ $roleAktif === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="hrd" {{ $roleAktif === 'hrd' ? 'selected' : '' }}>HRD</option>
                <option value="pelamar" {{ $roleAktif === 'pelamar' ? 'selected' : '' }}>Pelamar</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-container">
                Cari
            </button>
            <a href="{{ route('admin.akun') }}"
               class="px-4 py-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-sm font-semibold hover:bg-surface-container">
                Reset
            </a>
        </div>
    </form>
</section>

{{-- Tabel akun --}}
<section class="p-5 rounded-2xl bg-white shadow-sm border border-surface-container">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
        <div>
            <h2 class="font-bold text-primary text-lg">Daftar Akun</h2>
            <p class="text-xs text-on-surface-variant mt-1">
                Menampilkan {{ $akun->count() }} dari {{ $akun->total() }} akun
            </p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-xs uppercase text-on-surface-variant bg-surface-container-low">
                    <th class="py-3 px-3 rounded-l-lg">No.</th>
                    <th class="py-3 px-3">Nama</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">Role</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Terdaftar</th>
                    <th class="py-3 px-3 rounded-r-lg text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($akun as $index => $a)
                    <tr class="border-b border-surface-container last:border-0 hover:bg-surface-container-low/50">
                        <td class="py-3 px-3 text-on-surface-variant">
                            {{ $akun->firstItem() + $index }}
                        </td>

                        <td class="py-3 px-3 font-semibold text-primary whitespace-nowrap">
                            {{ $a->name }}
                            @if ($a->id === auth()->id())
                                <span class="text-xs text-secondary">(Anda)</span>
                            @endif
                        </td>

                        <td class="py-3 px-3 text-on-surface-variant">
                            {{ $a->email }}
                        </td>

                        <td class="py-3 px-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $a->role === 'admin' ? 'bg-primary text-white' : ($a->role === 'hrd' ? 'bg-violet-100 text-violet-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $a->roleLabel() }}
                            </span>
                        </td>

                        <td class="py-3 px-3">
                            @if ($a->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-3 text-on-surface-variant whitespace-nowrap">
                            {{ $a->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        {{-- Aksi akun --}}
                        <td class="py-3 px-3">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Edit --}}
                                <a href="{{ route('admin.akun.edit', $a->id) }}"
                                   title="Edit akun"
                                   class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 grid place-items-center">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>

                                {{-- Aktif / Nonaktif --}}
                                @if ($a->id !== auth()->id())
                                    <form action="{{ route('admin.akun.toggle', $a->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin {{ $a->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                title="{{ $a->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                                class="w-9 h-9 rounded-lg {{ $a->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} grid place-items-center">
                                            <span class="material-symbols-outlined text-lg">
                                                {{ $a->is_active ? 'block' : 'check_circle' }}
                                            </span>
                                        </button>
                                    </form>

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.akun.destroy', $a->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun {{ $a->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus akun"
                                                class="w-9 h-9 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 grid place-items-center">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-4xl block mb-2">person_search</span>
                            Akun tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $akun->links() }}
    </div>
</section>
@endsection
