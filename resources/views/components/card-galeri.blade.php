@props(['galeri'])

@php
    $tanggal = $galeri->tanggal_kegiatan?->copy()->locale('id');
    $category = $galeri->kategori?->nama;
    $agenda = $galeri->agenda?->nama;
    $fotoCount = $galeri->fotoCount();
    $description = \Illuminate\Support\Str::limit(strip_tags($galeri->deskripsi ?? ''), 110);
@endphp

<article {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg overflow-hidden flex flex-col h-full']) }}>
    <div class="relative">
        <button
            type="button"
            class="group block w-full"
            data-galeri-open
            data-galeri-src="{{ $galeri->coverUrl() }}"
            data-galeri-title="{{ $galeri->nama }}"
            data-galeri-alt="Foto arsip {{ $galeri->nama }}"
            data-galeri-meta="{{ collect([$category, $tanggal?->translatedFormat('j F Y')])->filter()->implode(' · ') }}"
            aria-label="Buka foto {{ $galeri->nama }}"
        >
            <img
                src="{{ $galeri->coverUrl() }}"
                alt="Foto arsip {{ $galeri->nama }}"
                width="960"
                height="720"
                loading="lazy"
                decoding="async"
                class="w-full aspect-[4/3] object-cover bg-surface-container group-hover:opacity-90 transition-opacity duration-state-change"
            >
        </button>
        <div class="absolute left-gutter-sm top-gutter-sm inline-flex items-center rounded bg-surface-dark/85 px-gutter-xs py-1 font-label text-label-sm text-on-surface-dark tabular-nums pointer-events-none">
            {{ number_format($fotoCount, 0, ',', '.') }} foto
        </div>
    </div>

    <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
        <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
            @if ($category)
                <span class="text-primary">{{ $category }}</span>
            @endif
            @if ($category && $tanggal)
                <span aria-hidden="true">·</span>
            @endif
            @if ($tanggal)
                <time datetime="{{ $galeri->tanggal_kegiatan->toDateString() }}">{{ $tanggal->translatedFormat('j F Y') }}</time>
            @endif
        </div>

        <h3 class="font-title text-title-md text-on-surface text-balance line-clamp-2">{{ $galeri->nama }}</h3>

        @if ($description !== '')
            <p class="font-body text-body-sm text-on-surface-muted line-clamp-2">{{ $description }}</p>
        @endif

        @if ($agenda)
            <p class="mt-auto pt-gutter-xs font-body text-body-sm text-on-surface-muted">
                Agenda: <span class="text-on-surface">{{ $agenda }}</span>
            </p>
        @endif
    </div>
</article>
