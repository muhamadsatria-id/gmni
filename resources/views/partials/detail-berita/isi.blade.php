@php
    $berita = $berita ?? null;
    $isi = trim((string) ($berita?->isi ?? ''));
    $isiLooksHtml = $isi !== '' && $isi !== strip_tags($isi);
    $gallery = $berita ? $berita->getMedia('gambar') : collect();
@endphp

@if ($berita)
    <article class="lg:col-span-8 flex flex-col gap-gutter-xl">
        <section class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Berita</p>
                <h2 class="font-headline text-headline-md text-on-surface">Isi berita</h2>
            </div>

            @if ($isi !== '')
                @if ($isiLooksHtml)
                    <div class="font-body text-body-md text-on-surface-muted [&_h2]:font-headline [&_h2]:text-headline-sm [&_h2]:text-on-surface [&_h2]:mt-gutter-lg [&_h2]:mb-gutter-sm [&_h3]:font-title [&_h3]:text-title-lg [&_h3]:text-on-surface [&_h3]:mt-gutter-md [&_h3]:mb-gutter-xs [&_p]:mb-gutter-md [&_p]:text-pretty [&_ul]:list-disc [&_ul]:pl-gutter-lg [&_ul]:mb-gutter-md [&_ol]:list-decimal [&_ol]:pl-gutter-lg [&_ol]:mb-gutter-md [&_li]:mb-gutter-xs [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-2 [&_blockquote]:border-primary [&_blockquote]:pl-gutter-md [&_blockquote]:text-on-surface [&_img]:rounded-lg [&_img]:my-gutter-md">
                        {!! $berita->isi !!}
                    </div>
                @else
                    <div class="font-body text-body-md text-on-surface-muted whitespace-pre-line text-pretty">{{ $berita->isi }}</div>
                @endif
            @else
                <p class="font-body text-body-md text-on-surface-muted">Isi berita belum tersedia.</p>
            @endif
        </section>

        @if ($gallery->isNotEmpty())
            <section class="flex flex-col gap-gutter-md border-t border-line pt-gutter-xl">
                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-md text-primary">Galeri foto</p>
                    <h2 class="font-headline text-headline-md text-on-surface">Dokumentasi berita</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($gallery as $media)
                        @php
                            $imageUrl = $media->hasGeneratedConversion('webp') ? $media->getUrl('webp') : $media->getUrl();
                        @endphp
                        <figure class="bg-surface border border-line rounded-lg overflow-hidden">
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $media->name ?: 'Foto berita ' . $berita->judul }}"
                                width="960"
                                height="720"
                                loading="lazy"
                                decoding="async"
                                class="w-full aspect-[4/3] object-cover bg-surface-container"
                            >
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endif
