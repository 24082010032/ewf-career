@extends('layouts.dasbor')

@section('title', 'Monitoring Program Magang')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Program Magang</h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau program magang dan jumlah pelamar yang masuk.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <form method="GET" action="{{ route('hrd.magang') }}"
              class="mb-5 flex flex-col gap-3 md:flex-row">
            <input
                type="text"
                name="cari"
                value="{{ $cari }}"
                placeholder="Cari nama program atau departemen..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm"
            >

            <select name="status"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="buka" {{ $status === 'buka' ? 'selected' : '' }}>
                    Dibuka
                </option>
                <option value="tutup" {{ $status === 'tutup' ? 'selected' : '' }}>
                    Ditutup
                </option>
            </select>

            <button type="submit"
                    class="rounded-lg bg-blue-900 px-5 py-2 text-sm font-semibold text-white">
                Cari
            </button>

            <a href="{{ route('hrd.magang') }}"
               class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm">
                Reset
            </a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Program Magang</th>
                        <th class="px-4 py-3">Departemen</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Jumlah Pelamar</th>
                        <th class="px-4 py-3">Batas Lamaran</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($magang as $item)
                        <tr>
                            <td class="px-4 py-4 font-medium text-gray-800">
                                {{ $item->judul }}
                            </td>
                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->departemen ?: '-' }}
                            </td>
                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->tipe }}
                            </td>
                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->lamaran_count }}
                            </td>
                            <td class="px-4 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($item->batas_lamaran)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-4">
                                @if ($item->status === 'buka')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Dibuka
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Ditutup
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Belum ada program magang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $magang->links() }}
        </div>
    </div>
</div>
@endsection
