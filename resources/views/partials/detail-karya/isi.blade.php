@php
    $karya = $karya ?? null;
    $abstrak = trim(strip_tags((string) ($karya?->abstrak ?? '')));
    $isi = trim((string) ($karya?->isi ?? ''));
    $dapus = trim((string) ($karya?->dapus ?? ''));
    $isiLooksHtml = $isi !== '' && $isi !== strip_tags($isi);
    $dapusLooksHtml = $dapus !== '' && $dapus !== strip_tags($dapus);
@endphp

@if ($karya)
    <article class="lg:col-span-8 flex flex-col gap-gutter-xl">
        <section class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Abstrak</p>
                <h2 class="font-headline text-headline-md text-on-surface">Abstrak</h2>
            </div>
            @if ($abstrak !== '')
                <p class="font-body text-body-md text-on-surface-muted text-pretty">{{ $karya->abstrak }}</p>
            @else
                <p class="font-body text-body-md text-on-surface-muted">Abstrak belum tersedia.</p>
            @endif
        </section>

        <section class="flex flex-col gap-gutter-md border-t border-line pt-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Isi karya</p>
                <h2 class="font-headline text-headline-md text-on-surface">Pembahasan</h2>
            </div>

            @if ($isi !== '')
                @if ($isiLooksHtml)
                    <div class="font-body text-body-md text-on-surface-muted [&_h2]:font-headline [&_h2]:text-headline-sm [&_h2]:text-on-surface [&_h2]:mt-gutter-lg [&_h2]:mb-gutter-sm [&_h3]:font-title [&_h3]:text-title-lg [&_h3]:text-on-surface [&_h3]:mt-gutter-md [&_h3]:mb-gutter-xs [&_p]:mb-gutter-md [&_p]:text-pretty [&_ul]:list-disc [&_ul]:pl-gutter-lg [&_ul]:mb-gutter-md [&_ol]:list-decimal [&_ol]:pl-gutter-lg [&_ol]:mb-gutter-md [&_li]:mb-gutter-xs [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-2 [&_blockquote]:border-primary [&_blockquote]:pl-gutter-md [&_blockquote]:text-on-surface">
                        {!! $karya->isi !!}
                    </div>
                @else
                    <div class="font-body text-body-md text-on-surface-muted whitespace-pre-line text-pretty">{{ $karya->isi }}</div>
                @endif
            @else
                <p class="font-body text-body-md text-on-surface-muted">Isi karya belum tersedia.</p>
            @endif
        </section>

        <section class="flex flex-col gap-gutter-md border-t border-line pt-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Referensi</p>
                <h2 class="font-headline text-headline-md text-on-surface">Daftar Pustaka</h2>
            </div>

            @if ($dapus !== '')
                @if ($dapusLooksHtml)
                    <div class="font-body text-body-sm text-on-surface-muted [&_ul]:list-disc [&_ul]:pl-gutter-lg [&_ol]:list-decimal [&_ol]:pl-gutter-lg [&_li]:mb-gutter-xs [&_p]:mb-gutter-sm [&_a]:text-primary [&_a]:underline">
                        {!! $karya->dapus !!}
                    </div>
                @else
                    <div class="font-body text-body-sm text-on-surface-muted whitespace-pre-line">{{ $karya->dapus }}</div>
                @endif
            @else
                <p class="font-body text-body-md text-on-surface-muted">Daftar pustaka belum tersedia.</p>
            @endif
        </section>
    </article>
@endif
