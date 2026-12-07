@extends('krs.layout')

@section('title', 'KRS & Input Nilai')

@section('content')
    <h1 class="mb-1 text-2xl font-semibold text-slate-900">Kartu Rencana Studi</h1>
    <p class="mb-6 text-sm text-slate-500">
        Pilih mahasiswa dan semester, lalu kelola mata kuliah dan nilainya.
    </p>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pilih mahasiswa & semester --}}
    <form method="GET" action="{{ route('krs.index') }}"
          class="mb-6 grid gap-4 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-2">
        <div>
            <label for="nim" class="mb-1 block text-sm font-medium">Mahasiswa</label>
            <select id="nim" name="nim" onchange="this.form.submit()"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">— Pilih mahasiswa —</option>
                @foreach ($mahasiswa as $m)
                    <option value="{{ $m->nim }}" @selected($selected && $selected->nim === $m->nim)>
                        {{ $m->nim }} – {{ $m->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="semester" class="mb-1 block text-sm font-medium">Semester</label>
            <select id="semester" name="semester" onchange="this.form.submit()"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm">
                @foreach ($semesterList as $s)
                    <option value="{{ $s }}" @selected($s === $semester)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <noscript>
            <button class="rounded-md bg-slate-900 px-4 py-2 text-sm text-white">Tampilkan</button>
        </noscript>
    </form>

    @if (! $selected)
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500">
            Pilih mahasiswa untuk melihat atau mengisi KRS.
        </div>
    @else
        @php
            $persen = $maxSks > 0 ? min(100, round($totalSks / $maxSks * 100)) : 0;
            $penuh  = $totalSks >= $maxSks;
        @endphp

        {{-- Ringkasan mahasiswa + total SKS --}}
        <section class="mb-6 grid gap-4 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-2">
            <div>
                <div class="text-lg font-semibold text-slate-900">{{ $selected->nama }}</div>
                <div class="text-sm text-slate-500">
                    {{ $selected->nim }} · {{ $selected->prodi }} · Angkatan {{ $selected->angkatan }}
                </div>
                <div class="mt-1 text-sm text-slate-500">Semester {{ $semester }}</div>
            </div>
            <div>
                <div class="mb-1 flex items-baseline justify-between text-sm">
                    <span class="font-medium">Total SKS</span>
                    <span class="{{ $penuh ? 'text-amber-700' : 'text-slate-700' }}">
                        <span class="text-xl font-semibold">{{ $totalSks }}</span> / {{ $maxSks }}
                    </span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full {{ $penuh ? 'bg-amber-500' : 'bg-blue-600' }}"
                         style="width: {{ $persen }}%"></div>
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Sisa kuota {{ max(0, $maxSks - $totalSks) }} SKS
                </div>
            </div>
        </section>

        {{-- Tambah mata kuliah --}}
        <section class="mb-6 rounded-lg border border-slate-200 bg-white p-4">
            <h2 class="mb-3 font-semibold text-slate-900">Tambah mata kuliah</h2>

            @if ($available->isEmpty())
                <p class="text-sm text-slate-500">Semua mata kuliah sudah diambil pada semester ini.</p>
            @else
                <form method="POST" action="{{ route('krs.store') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    @csrf
                    <input type="hidden" name="nim" value="{{ $selected->nim }}">
                    <input type="hidden" name="semester" value="{{ $semester }}">

                    <div class="flex-1">
                        <label for="kode_mk" class="mb-1 block text-sm font-medium">Mata kuliah</label>
                        <select id="kode_mk" name="kode_mk" required
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="" data-sks="0">— Pilih mata kuliah —</option>
                            @foreach ($available as $mk)
                                <option value="{{ $mk->kode_mk }}" data-sks="{{ $mk->sks }}"
                                        @selected(old('kode_mk') === $mk->kode_mk)>
                                    {{ $mk->kode_mk }} – {{ $mk->nama_mk }} ({{ $mk->sks }} SKS) · {{ $mk->nama_dosen }}
                                </option>
                            @endforeach
                        </select>
                        <p id="preview" class="mt-1 min-h-5 text-xs text-slate-500"></p>
                    </div>
                    <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Tambahkan
                    </button>
                </form>
            @endif
        </section>

        {{-- Daftar KRS --}}
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-4 py-3 font-semibold text-slate-900">
                Mata kuliah yang diambil
            </div>

            @if ($krs->isEmpty())
                <p class="px-4 py-8 text-center text-sm text-slate-500">
                    Belum ada mata kuliah pada KRS semester ini.
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-4 py-2 font-medium">Kode</th>
                                <th class="px-4 py-2 font-medium">Mata kuliah</th>
                                <th class="px-4 py-2 font-medium">Dosen</th>
                                <th class="px-4 py-2 text-right font-medium">SKS</th>
                                <th class="px-4 py-2 font-medium">Nilai angka</th>
                                <th class="px-4 py-2 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($krs as $row)
                                <tr>
                                    <td class="px-4 py-2 font-mono text-xs">{{ $row->kode_mk }}</td>
                                    <td class="px-4 py-2">{{ $row->nama_mk }}</td>
                                    <td class="px-4 py-2 text-slate-600">{{ $row->nama_dosen }}</td>
                                    <td class="px-4 py-2 text-right">{{ $row->sks }}</td>
                                    <td class="px-4 py-2">
                                        <form method="POST" action="{{ route('krs.nilai') }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="nim" value="{{ $row->nim }}">
                                            <input type="hidden" name="kode_mk" value="{{ $row->kode_mk }}">
                                            <input type="hidden" name="semester" value="{{ $row->semester }}">
                                            <input type="number" name="nilai_angka" step="0.01" min="0" max="100"
                                                   value="{{ $row->nilai_angka !== null ? rtrim(rtrim($row->nilai_angka, '0'), '.') : '' }}"
                                                   placeholder="Belum dinilai"
                                                   aria-label="Nilai {{ $row->nama_mk }}"
                                                   class="w-28 rounded-md border border-slate-300 px-2 py-1 text-sm">
                                            <button type="submit"
                                                    class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium hover:bg-slate-50">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-2 text-right">
                                        <form method="POST" action="{{ route('krs.destroy') }}"
                                              onsubmit="return confirm('Hapus {{ addslashes($row->nama_mk) }} dari KRS?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="nim" value="{{ $row->nim }}">
                                            <input type="hidden" name="kode_mk" value="{{ $row->kode_mk }}">
                                            <input type="hidden" name="semester" value="{{ $row->semester }}">
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-medium">
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right">Total SKS</td>
                                <td class="px-4 py-2 text-right">{{ $totalSks }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </section>

        <script>
            // Pratinjau total SKS sebelum mata kuliah ditambahkan.
            (function () {
                const select = document.getElementById('kode_mk');
                const preview = document.getElementById('preview');
                if (!select) return;
                const current = {{ $totalSks }}, max = {{ $maxSks }};
                function update() {
                    const sks = parseInt(select.selectedOptions[0].dataset.sks || '0', 10);
                    if (!sks) { preview.textContent = ''; return; }
                    const total = current + sks;
                    preview.textContent = 'Total SKS setelah ditambah: ' + total + ' / ' + max
                        + (total > max ? ' — melebihi batas, akan ditolak.' : '');
                    preview.className = 'mt-1 min-h-5 text-xs ' + (total > max ? 'text-red-600' : 'text-slate-500');
                }
                select.addEventListener('change', update);
                update();
            })();
        </script>
    @endif
@endsection
