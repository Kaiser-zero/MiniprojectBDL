@extends('layout.app')

@section('title', $judul)

@section('content')
<div class="mx-auto max-w-4xl space-y-4">
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800">{{ $judul }} Mahasiswa</h2>
        <p class="mt-1 text-sm text-gray-500">
            Cari mahasiswa berdasarkan NIM atau nama, lalu pilih untuk membuka {{ strtolower($judul) }}.
        </p>

        <form method="GET" action="{{ route($routeCari) }}"
              class="mt-4 flex flex-col gap-2 sm:flex-row">
            <input type="text" name="q" value="{{ $kata }}" maxlength="60" autofocus
                   placeholder="Ketik NIM atau nama mahasiswa…"
                   class="w-full min-w-0 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200">

            <button type="submit"
                    class="shrink-0 whitespace-nowrap rounded-lg bg-purple-700 px-5 py-2 text-sm font-medium text-white hover:bg-purple-800">
                Cari
            </button>
        </form>
    </div>

    @if ($galat)
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            {{ $galat }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-3 text-sm text-gray-500">
            @if ($kata !== '')
                {{ count($hasil) }} hasil untuk “{{ $kata }}”
            @else
                Daftar mahasiswa ({{ count($hasil) }})
            @endif
        </div>

        @if (count($hasil) === 0)
            <div class="px-5 py-10 text-center text-sm text-gray-500">
                Tidak ada mahasiswa yang cocok{{ $kata !== '' ? ' dengan “' . $kata . '”' : '' }}.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-3">NIM</th>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Program Studi</th>
                            <th class="px-5 py-3">Angkatan</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($hasil as $m)
                            <tr class="hover:bg-purple-50">
                                <td class="px-5 py-3 font-mono">{{ $m->nim }}</td>
                                <td class="px-5 py-3 font-medium text-gray-800">{{ $m->nama }}</td>
                                <td class="px-5 py-3">{{ $m->nama_prodi }}</td>
                                <td class="px-5 py-3">{{ $m->angkatan }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route($routeTujuan, $m->nim) }}"
                                       class="whitespace-nowrap rounded-lg bg-purple-100 px-3 py-1.5 text-xs font-medium text-purple-800 hover:bg-purple-200">
                                        Buka
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
