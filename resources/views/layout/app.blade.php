@php
    $pengaturan = $pengaturan ?? null;
    $sosialMedia = $sosialMedia ?? collect();
    $dpkList = $dpkList ?? collect();

    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $defaultDescription = $pengaturan?->tagline ?? 'Dewan Pimpinan Cabang Gerakan Mahasiswa Nasional Indonesia Sukabumi Raya.';
    $pageTitle = trim($__env->yieldContent('title', $siteName));
    $pageTitle = \Illuminate\Support\Str::limit($pageTitle, 60, '');
    $pageDescription = trim($__env->yieldContent('description', $defaultDescription));
    $canonicalUrl = $metaCanonical ?? url()->current();
    $metaImageUrl = $metaImage ?? asset('images/gmni-crest.jpg');
    $metaTypeValue = $metaType ?? 'website';
    $robotsValue = $metaRobots ?? 'index,follow';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robotsValue }}">
    <meta name="theme-color" content="#b70011">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <meta property="og:type" content="{{ $metaTypeValue }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $metaImageUrl }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $pageTitle }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $metaImageUrl }}">

    @if (isset($seoModel) && $seoModel && function_exists('seo'))
        @php
            try {
                echo seo()->for($seoModel);
            } catch (\Throwable $e) {
                // Fallback meta manual sudah dirender di atas.
            }
        @endphp
    @endif

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => url('/'),
            'description' => $pageDescription,
            'inLanguage' => 'id-ID',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="stitch-home bg-surface text-on-surface font-body min-h-screen flex flex-col">
    <x-header
        :pengaturan="$pengaturan ?? null"
        :sosial-media="$sosialMedia ?? collect()"
    />

    <main id="main-content" class="flex-1 w-full">
        @yield('content')
    </main>

    <x-footer
        :pengaturan="$pengaturan ?? null"
        :sosial-media="$sosialMedia ?? collect()"
        :dpk-list="$dpkList ?? collect()"
    />

    <x-galeri-modal />

    @stack('scripts')
</body>
</html>
