@php
    $menu = config('siakad_menu', []);
    $href = fn (?string $nama) => ($nama && Route::has($nama)) ? route($nama) : '#';
    $linkAktif = 'bg-purple-700 text-white';
    $linkBiasa = 'text-purple-200 hover:bg-purple-800 hover:text-white';
@endphp

<div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden print:hidden"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-purple-900 transition-transform duration-200 lg:translate-x-0 print:hidden">
    <div class="border-b border-purple-800 px-6 py-5">
        <div class="text-xl font-bold tracking-wide text-white">SiAkad</div>
        <div class="text-xs text-purple-300">Sistem Informasi Akademik</div>
    </div>

    <nav class="space-y-1 px-3 py-4 text-sm">
        @foreach ($menu as $item)
            @php $aktif = request()->routeIs(...($item['active'] ?? [])); @endphp

            @if (! empty($item['children']))
                <details class="group" @if ($aktif) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 {{ $aktif ? $linkAktif : $linkBiasa }}">
                        <span>{{ $item['label'] }}</span>
                        <svg class="h-4 w-4 transition-transform group-open:rotate-90" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.17 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd"/>
                        </svg>
                    </summary>
                    <div class="mt-1 space-y-1 pl-4">
                        @foreach ($item['children'] as $anak)
                            @php $anakAktif = request()->routeIs(...($anak['active'] ?? [])); @endphp
                            <a href="{{ $href($anak['route'] ?? null) }}"
                               class="block rounded-lg px-3 py-2 {{ $anakAktif ? 'bg-purple-600 text-white' : $linkBiasa }}">
                                {{ $anak['label'] }}
                            </a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ $href($item['route'] ?? null) }}"
                   class="block rounded-lg px-3 py-2 {{ $aktif ? $linkAktif : $linkBiasa }}">
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </nav>
</aside>
