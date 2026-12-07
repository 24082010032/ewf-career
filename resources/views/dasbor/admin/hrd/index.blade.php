@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">

    {{-- Header halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola HRD</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola akun HRD dan recruiter perusahaan.
            </p>
        </div>

        <a href="{{ route('admin.hrd.create') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800 transition">
            + Tambah HRD
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total HRD</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalHrd }}</h2>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Akun Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">{{ $hrdAktif }}</h2>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Akun Nonaktif</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2">{{ $hrdNonaktif }}</h2>
        </div>
    </div>

    {{-- Pencarian --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <form action="{{ route('admin.hrd') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau email HRD..."
                class="flex-1 rounded-lg border-gray-300 text-sm focus:border-blue-800 focus:ring-blue-800"
            >

            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-700">
                Cari
            </button>

            @if ($search)
                <a href="{{ route('admin.hrd') }}"
                   class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 text-sm text-center hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel HRD --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">Daftar Akun HRD</h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar seluruh akun HRD yang terdaftar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama HRD</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Dibuat</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($hrd as $index => $akun)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $hrd->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $akun->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $akun->email }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($akun->is_active)
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-500">
                                {{ $akun->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.hrd.edit', $akun->id) }}"
                                       class="px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-medium">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.hrd.toggle', $akun->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-md {{ $akun->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} text-xs font-medium">
                                            {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.hrd.destroy', $akun->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun HRD ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-md bg-red-50 text-red-700 hover:bg-red-100 text-xs font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-700">Belum ada akun HRD</p>
                                <p class="text-gray-500 text-sm mt-1">
                                    Tambahkan akun HRD untuk mulai mengelola recruiter.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($hrd->hasPages())
            <div class="p-5 border-t border-gray-200">
                {{ $hrd->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
