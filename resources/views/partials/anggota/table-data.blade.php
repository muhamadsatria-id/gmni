@php
    $anggota = $anggota ?? null;
    $dpkList = $dpkList ?? collect();
    $statusOptions = $statusOptions ?? [];
    $jenjangOptions = $jenjangOptions ?? collect();
    $strataOptions = $strataOptions ?? collect();
    $search = $search ?? '';
    $dpkId = $dpkId ?? 0;
    $status = $status ?? '';
    $jenjang = $jenjang ?? '';
    $strata = $strata ?? '';
    $hasFilters = $hasFilters ?? false;
@endphp

<section class="container max-w-6xl mx-auto px-gutter-lg py-gutter-md flex flex-col gap-gutter-lg">
    <form method="GET" action="{{ route('anggota.index') }}" class="flex flex-wrap items-center gap-gutter-md" role="search" aria-label="Cari dan filter data anggota">
        <div class="bg-primary text-on-primary rounded px-gutter-md flex items-center gap-gutter-xs min-h-11 min-w-[240px] flex-1 sm:flex-none">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">search</span>
            <label for="anggota-search" class="sr-only">Cari anggota</label>
            <input
                id="anggota-search"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Nama, KTA, kampus, komisariat..."
                autocomplete="off"
                class="h-11 bg-transparent border-0 p-0 font-body text-body-sm text-on-primary placeholder:text-on-primary/80 focus:ring-0 w-full min-w-0"
            >
        </div>

        <div class="bg-primary text-on-primary rounded px-gutter-md flex items-center gap-gutter-xs min-h-11">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">filter_list</span>
            <label for="anggota-dpk" class="sr-only">Komisariat</label>
            <select
                id="anggota-dpk"
                name="dpk"
                onchange="this.form.requestSubmit()"
                class="h-11 bg-transparent border-0 p-0 font-body text-body-sm text-on-primary focus:ring-0 cursor-pointer max-w-[220px]"
            >
                <option value="" class="bg-surface text-on-surface">Semua Komisariat</option>
                @foreach ($dpkList as $dpkOption)
                    <option value="{{ $dpkOption->id }}" class="bg-surface text-on-surface" @selected((string) $dpkId === (string) $dpkOption->id)>{{ $dpkOption->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="bg-primary text-on-primary rounded px-gutter-md flex items-center gap-gutter-xs min-h-11">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">badge</span>
            <label for="anggota-status" class="sr-only">Status keanggotaan</label>
            <select
                id="anggota-status"
                name="status"
                onchange="this.form.requestSubmit()"
                class="h-11 bg-transparent border-0 p-0 font-body text-body-sm text-on-primary focus:ring-0 cursor-pointer max-w-[180px]"
            >
                <option value="" class="bg-surface text-on-surface">Semua Status</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" class="bg-surface text-on-surface" @selected($status === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        @if ($jenjangOptions->isNotEmpty())
            <div class="bg-primary text-on-primary rounded px-gutter-md flex items-center gap-gutter-xs min-h-11">
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">school</span>
                <label for="anggota-jenjang" class="sr-only">Jenjang kaderisasi</label>
                <select
                    id="anggota-jenjang"
                    name="jenjang"
                    onchange="this.form.requestSubmit()"
                    class="h-11 bg-transparent border-0 p-0 font-body text-body-sm text-on-primary focus:ring-0 cursor-pointer max-w-[220px]"
                >
                    <option value="" class="bg-surface text-on-surface">Semua Jenjang Kaderisasi</option>
                    @foreach ($jenjangOptions as $jenjangOption)
                        <option value="{{ $jenjangOption }}" class="bg-surface text-on-surface" @selected($jenjang === (string) $jenjangOption)>{{ $jenjangOption }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if ($strataOptions->isNotEmpty())
            <div class="bg-primary text-on-primary rounded px-gutter-md flex items-center gap-gutter-xs min-h-11">
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">layers</span>
                <label for="anggota-strata" class="sr-only">Strata pendidikan</label>
                <select
                    id="anggota-strata"
                    name="strata"
                    onchange="this.form.requestSubmit()"
                    class="h-11 bg-transparent border-0 p-0 font-body text-body-sm text-on-primary focus:ring-0 cursor-pointer max-w-[180px]"
                >
                    <option value="" class="bg-surface text-on-surface">Semua Strata</option>
                    @foreach ($strataOptions as $strataOption)
                        <option value="{{ $strataOption }}" class="bg-surface text-on-surface" @selected($strata === (string) $strataOption)>{{ $strataOption }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <button type="submit" class="sr-only">Terapkan filter</button>

        @if ($hasFilters)
            <a href="{{ route('anggota.index') }}" class="inline-flex items-center gap-gutter-xs min-h-11 font-label text-label-md text-on-surface hover:text-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">restart_alt</span>
                <span>Reset</span>
            </a>
        @endif
    </form>

    @if ($anggota && $anggota->isNotEmpty())
        <div class="rounded-md overflow-x-auto border border-outline-dark bg-surface-dark">
            <table class="w-full min-w-[1100px] text-left border-collapse">
                <thead>
                    <tr class="bg-primary text-on-primary">
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[160px]">Nama</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[260px]">Alamat, Tanggal Lahir &amp; Kontak</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[180px]">Komisariat</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[180px]">Strata</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[140px]">Kaderisasi</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[180px]">Jabatan</th>
                        <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md min-w-[140px]">KTA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-dark text-on-surface-dark">
                    @foreach ($anggota as $member)
                        @php
                            $kaderisasi = $member->jenjang_kaderisasi
                                ?: $member->riwayatKaderisasi->first()?->jenjang;
                            $jabatan = $member->jabatan
                                ?: $member->struktural->first()?->jabatan;
                            $statusLabel = $member->status_keanggotaan ?: 'Belum diisi';
                            $isActive = $member->status_keanggotaan === 'aktif';
                        @endphp

                        <tr @class(['bg-ink-soft' => $ktaAnggota?->is($member)])>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                <span class="block text-on-surface-dark">{{ $member->nama }}</span>
                                <!-- @if ($member->no_kta)
                                    <span class="block font-label text-label-sm text-on-surface-dark-muted tabular-nums">{{ $member->no_kta }}</span>
                                @endif -->
                                <!-- <span class="inline-flex items-center gap-gutter-xs mt-gutter-xs font-label text-label-sm text-on-surface-dark-muted">
                                    <span @class([
                                        'w-1.5 h-1.5 rounded-full',
                                        'bg-primary' => $isActive,
                                        'bg-on-surface-dark-muted' => ! $isActive,
                                    ]) aria-hidden="true"></span>
                                    <span>{{ ucfirst($statusLabel) }}</span>
                                </span> -->
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span>{{ $member->alamat ?: 'Alamat belum tersedia' }}</span>
                                    <span class="tabular-nums">
                                        {{ $member->tanggal_lahir?->locale('id')->translatedFormat('j F Y') ?? 'Tanggal lahir belum tersedia' }}<br>
                                        {{ $member->no_hp ?: 'Kontak belum tersedia' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                {{ $member->dpk?->nama ?: 'Belum terhubung ke DPK' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                <span class="block">{{ $member->strata ?: 'Strata belum tersedia' }}</span>
                                @if ($member->jurusan)
                                    <span class="block">{{ $member->jurusan }}</span>
                                @endif
                                @if ($member->kampus)
                                    <span class="block">{{ $member->kampus }}</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                {{ $kaderisasi ?: 'Belum tersedia' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm">
                                {{ $jabatan ?: 'Belum tersedia' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top whitespace-nowrap">
                                <a
                                    href="{{ request()->fullUrlWithQuery(['kta' => $member->id]).'#kta' }}"
                                    @if ($ktaAnggota?->is($member)) aria-current="true" @endif
                                    class="inline-flex items-center gap-gutter-xs min-h-11 font-label text-label-sm text-on-surface-dark underline underline-offset-2 decoration-on-surface-dark/60 hover:text-brand hover:decoration-brand transition-colors duration-state-change"
                                >
                                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">id_card</span>
                                    <span>{{ $ktaAnggota?->is($member) ? 'KTA terpilih' : 'Lihat KTA' }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($anggota->hasPages())
            @php
                $currentPage = $anggota->currentPage();
                $lastPage = $anggota->lastPage();
                $startPage = max(1, $currentPage - 1);
                $endPage = min($lastPage, $currentPage + 1);
            @endphp

            <nav aria-label="Paginasi Tabel Anggota" class="flex flex-wrap items-center justify-center gap-gutter-xs py-gutter-sm tabular-nums">
                @if ($anggota->onFirstPage())
                    <span class="inline-flex items-center justify-center min-h-11 sm:min-h-0 px-gutter-sm py-gutter-xs rounded-sm bg-surface-container text-on-surface-muted font-label text-label-sm cursor-not-allowed">Prev</span>
                @else
                    <a href="{{ $anggota->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center min-h-11 sm:min-h-0 px-gutter-sm py-gutter-xs rounded-sm border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change">Prev</a>
                @endif

                @if ($startPage > 1)
                    <a href="{{ $anggota->url(1) }}" class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-sm flex items-center justify-center transition-colors duration-state-change">1</a>
                    @if ($startPage > 2)
                        <span class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm border border-outline bg-surface text-on-surface-muted font-label text-label-sm flex items-center justify-center">...</span>
                    @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page === $currentPage)
                        <span aria-current="page" class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm bg-primary text-on-primary font-label text-label-sm flex items-center justify-center">{{ $page }}</span>
                    @else
                        <a href="{{ $anggota->url($page) }}" class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-sm flex items-center justify-center transition-colors duration-state-change">{{ $page }}</a>
                    @endif
                @endfor

                @if ($endPage < $lastPage)
                    @if ($endPage < $lastPage - 1)
                        <span class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm border border-outline bg-surface text-on-surface-muted font-label text-label-sm flex items-center justify-center">...</span>
                    @endif
                    <a href="{{ $anggota->url($lastPage) }}" class="w-11 h-11 sm:w-7 sm:h-7 rounded-sm border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-sm flex items-center justify-center transition-colors duration-state-change">{{ $lastPage }}</a>
                @endif

                @if ($anggota->hasMorePages())
                    <a href="{{ $anggota->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center min-h-11 sm:min-h-0 px-gutter-sm py-gutter-xs rounded-sm border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change">Next</a>
                @else
                    <span class="inline-flex items-center justify-center min-h-11 sm:min-h-0 px-gutter-sm py-gutter-xs rounded-sm bg-surface-container text-on-surface-muted font-label text-label-sm cursor-not-allowed">Next</span>
                @endif
            </nav>
        @endif
    @else
        <div class="rounded-md border border-outline-dark bg-surface-dark p-gutter-xl text-center">
            <p class="font-title text-title-md text-on-surface-dark">
                {{ $hasFilters ? 'Tidak ada anggota yang cocok dengan filter.' : 'Belum ada data anggota.' }}
            </p>
            <p class="font-body text-body-sm text-on-surface-dark-muted mt-gutter-xs">
                @if ($hasFilters)
                    Coba ubah kata kunci atau <a href="{{ route('anggota.index') }}" class="underline hover:text-on-surface-dark">reset filter</a>.
                @else
                    Data anggota akan tampil setelah ditambahkan melalui panel admin.
                @endif
            </p>
        </div>
    @endif
</section>
