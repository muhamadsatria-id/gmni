<?php

namespace App\Http\Controllers;

use App\Models\Dpk;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MasukController extends Controller
{
    public function create(): View
    {
        $pengaturan = Pengaturan::query()->first();

        return view('pages.masuk', [
            'pengaturan' => $pengaturan,
            'sosialMedia' => SosialMedia::query()->active()->orderBy('urutan')->get(),
            'dpkList' => Dpk::query()->active()->orderBy('nama')->get(),
            'metaTitle' => 'Masuk - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'),
            'metaDescription' => 'Halaman masuk anggota GMNI Sukabumi Raya.',
            'metaCanonical' => route('masuk'),
            'metaImage' => asset('images/gmni-crest.jpg'),
            'metaType' => 'website',
            'metaRobots' => 'noindex,nofollow',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = $request->user();

            if (! $user || ! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun Anda tidak aktif.']);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
