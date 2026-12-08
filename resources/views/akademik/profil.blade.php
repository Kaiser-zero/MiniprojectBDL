@extends('layout.app')

@section('title', 'Profil Akademik')

@section('content')
@php
    $inisial = collect(preg_split('/\s+/', trim($mhs->nama)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
    $adaKrs = count($daftarTahun) > 0;
@endphp

<div class="mx-auto max-w-5xl space-y-5">
    <a href="{{ route('akademik.profil') }}" class="text-sm text-purple-700 hover:underline">&larr; Cari mahasiswa lain</a>

    {{-- Identitas mahasiswa --}}
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-purple-100 text-xl font-bold text-purple-800">{{ $inisial }}</div>
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-gray-900">{{ $mhs->nama }}</h2>
                <dl class="mt-2 grid grid-cols-1 gap-x-8 gap-y-1 text-sm sm:grid-cols-2 lg:grid-cols-3">
    <div class="flex gap-2">
        <dt class="w-24 text-gray-500">NIM</dt>
        <dd class="font-mono">{{ $mhs->nim }}</dd>
    </div>

    <div class="flex gap-2">
        <dt class="w-24 text-gray-500">Prodi</dt>
        <dd>{{ $mhs->nama_prodi }}</dd>
    </div>

    <div class="flex gap-2">
        <dt class="w-24 text-gray-500">Angkatan</dt>
        <dd>{{ $mhs->angkatan }}</dd>
    </div>
</dl>
            </div>
            <a href="{{ route('akademik.transkrip.show', $mhs->nim) }}"
               class="rounded-lg bg-purple-700 px-4 py-2 text-center text-sm font-medium text-white hover:bg-purple-800">
                Lihat Transkrip
            </a>
        </div>
    </section>

    @if ($peringatan)
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800" role="alert">{{ $peringatan }}</div>
    @endif

    @if (! $adaKrs)
        <section class="rounded-xl border border-dashed border-gray-300 bg-white px-5 py-10 text-center text-sm text-gray-500">
            Mahasiswa ini belum memiliki data KRS.
        </section>
    @else
        {{-- Filter periode --}}
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800">Kartu Rencana Studi</h3>
            <form method="GET" action="{{ route('akademik.profil.show', $mhs->nim) }}" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end">
                <label class="text-sm">
                    <span class="mb-1 block text-gray-600">Tahun ajaran</span>
                    <select name="tahun_ajaran" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200">
                        @foreach ($daftarTahun as $t)
                            <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm">
                    <span class="mb-1 block text-gray-600">Semester</span>
                    <select name="semester" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200">
                        @foreach (['Ganjil', 'Genap'] as $s)
                            <option value="{{ $s }}" @selected($s === $semester)>{{ $s }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-lg bg-purple-700 px-5 py-2 text-sm font-medium text-white hover:bg-purple-800">Tampilkan</button>
            </form>
        </section>

        {{-- Ringkasan --}}
        <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="text-xs text-gray-500">Periode</div>
                <div class="mt-1 font-semibold text-gray-900">{{ $tahun }} {{ $semester }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="text-xs text-gray-500">Total mata kuliah</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $totalMk }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="text-xs text-gray-500">Total SKS semester</div>
                <div class="mt-1 text-2xl font-bold text-purple-800">{{ $totalSks }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="text-xs text-gray-500">Rata-rata tertimbang SKS (semester)</div>
                <div class="mt-1 text-2xl font-bold text-purple-800">{{ \App\Support\Nilai::tampil($rataSemester->rata_rata_tertimbang ?? null) }}</div>
            </div>
        </section>

        {{-- Tabel KRS --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode MK</th>
                            <th class="px-4 py-3">Nama Mata Kuliah</th>
                            <th class="px-4 py-3 text-center">SKS</th>
                            <th class="px-4 py-3 text-center">Nilai Angka</th>
                            <th class="px-4 py-3 text-center">Nilai Huruf</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($krs as $i => $b)
                            <tr>
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-mono">{{ $b->kode_mk }}</td>
                                <td class="px-4 py-3">{{ $b->nama_mk }}</td>
                                <td class="px-4 py-3 text-center">{{ $b->sks }}</td>
                                <td class="px-4 py-3 text-center">{{ $b->nilai_tampil }}</td>
                                <td class="px-4 py-3 text-center font-semibold">{{ $b->huruf }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada KRS pada {{ $tahun }} {{ $semester }}.</td></tr>
                        @endforelse
                    </tbody>
                    @if (count($krs) > 0)
                        <tfoot class="bg-gray-50 font-semibold">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right">Total SKS</td>
                                <td class="px-4 py-3 text-center">{{ $totalSks }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>

        {{-- Rata-rata tertimbang --}}
        <section class="rounded-xl border border-purple-200 bg-purple-50 p-5 text-sm text-gray-700">
            <h3 class="font-semibold text-purple-900">Rata-rata nilai tertimbang SKS</h3>
            <p class="mt-1">Rumus: Σ(nilai angka × SKS) ÷ Σ SKS. Hanya mata kuliah yang sudah bernilai yang dihitung; nilai kosong (“-”) tidak dianggap 0.</p>
            <ul class="mt-3 space-y-1">
                <li>
                    <span class="text-gray-500">Semester {{ $tahun }} {{ $semester }}:</span>
                    @if (($rataSemester->sks_dinilai ?? null) !== null)
                        {{ rtrim(rtrim(number_format((float) $rataSemester->total_bobot, 2, '.', ''), '0'), '.') }} ÷ {{ (int) $rataSemester->sks_dinilai }} =
                    @endif
                    <strong>{{ \App\Support\Nilai::tampil($rataSemester->rata_rata_tertimbang ?? null) }}</strong>
                </li>
                <li>
                    <span class="text-gray-500">Keseluruhan riwayat nilai:</span>
                    @if (($rataKeseluruhan->sks_dinilai ?? null) !== null)
                        {{ rtrim(rtrim(number_format((float) $rataKeseluruhan->total_bobot, 2, '.', ''), '0'), '.') }} ÷ {{ (int) $rataKeseluruhan->sks_dinilai }} =
                    @endif
                    <strong>{{ \App\Support\Nilai::tampil($rataKeseluruhan->rata_rata_tertimbang ?? null) }}</strong>
                </li>
            </ul>
            <p class="mt-3 text-xs text-gray-500">Skala 0–100, berbeda dari IPK tersimpan (skala 0–4) pada identitas di atas.</p>
        </section>
    @endif
</div>
@endsection
