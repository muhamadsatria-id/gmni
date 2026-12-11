@extends('layout.app')

@section('title', 'Masuk Anggota - ' . ($pengaturan?->nama_situs ?? 'GMNI Sukabumi Raya'))
@section('description', 'Masuk untuk mengakses dokumen khusus anggota GMNI Sukabumi Raya.')

@section('content')
    <section class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl">
        <div class="max-w-md mx-auto bg-surface border border-line rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Akses Anggota</p>
                <h1 class="font-headline text-headline-md text-on-surface text-balance">Masuk ke akun Anda</h1>
                <p class="font-body text-body-sm text-on-surface-muted">
                    Gunakan akun anggota/pengurus untuk mengakses dokumen karya ilmiah yang dibatasi.
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded border border-line bg-surface-container p-gutter-sm" role="alert">
                    <p class="font-body text-body-sm text-on-surface">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('masuk.store') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <div class="flex flex-col gap-gutter-xs">
                    <label for="email" class="font-label text-label-md text-on-surface">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        class="min-h-11 w-full rounded border border-line bg-surface px-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:border-primary"
                    >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="password" class="font-label text-label-md text-on-surface">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="min-h-11 w-full rounded border border-line bg-surface px-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:border-primary"
                    >
                </div>

                <label class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface-muted">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-line">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                    Masuk
                </button>
            </form>

            <p class="font-body text-body-sm text-on-surface-muted">
                Akses panel admin tetap melalui <a href="{{ url('/admin/login') }}" class="text-primary hover:text-primary-hover underline">halaman admin</a>.
            </p>
        </div>
    </section>
@endsection
