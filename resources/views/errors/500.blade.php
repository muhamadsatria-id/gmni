<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Terjadi Kesalahan | GMNI Sukabumi Raya</title>
    <meta name="robots" content="noindex,nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex items-center justify-center px-gutter-lg py-gutter-xl">
    <main class="w-full max-w-xl border border-line rounded-lg bg-surface p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
        <img src="{{ asset('images/gmni-crest.jpg') }}" alt="Lambang GMNI" width="64" height="64" class="w-16 h-16 object-contain">
        <p class="font-label text-label-md text-primary">Error 500</p>
        <h1 class="font-headline text-headline-md text-on-surface text-balance">Terjadi kesalahan pada server</h1>
        <p class="font-body text-body-md text-on-surface-muted text-pretty">
            Kami sedang mengalami kendala. Silakan coba beberapa saat lagi atau kembali ke beranda.
        </p>
        <div class="flex flex-col sm:flex-row items-center gap-gutter-sm pt-gutter-sm">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                Kembali ke Beranda
            </a>
            <button type="button" onclick="history.back()" class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">
                Kembali
            </button>
        </div>
    </main>
</body>
</html>
