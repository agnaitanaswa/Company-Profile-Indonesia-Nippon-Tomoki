
<?php

use App\Http\Controllers\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// HALAMAN WEBSITE
Route::get('/', [Controllers::class, 'beranda'])
    ->name('beranda');

Route::get('/tentang-kami', [Controllers::class, 'tentangKami'])
    ->name('tentang-kami');

Route::get('/layanan', [Controllers::class, 'layanan'])
    ->name('layanan');

Route::get('/galeri', [Controllers::class, 'galeri'])
    ->name('galeri');

Route::get('/kontak', [Controllers::class, 'kontak'])
    ->name('kontak');

Route::get('/konsultasi-gratis', [Controllers::class, 'konsultasiGratis'])
    ->name('konsultasi-gratis');

// SWITCH BAHASA
Route::post('/change-language', function (Request $request) {

    $request->validate([
        'locale' => 'required|in:id,ja',
    ]);

    session(['locale' => $request->input('locale')]);

    $previousUrl = $request->headers->get('referer');
    $previousUrl = $request->headers->get('referer');
    $previousParts = $previousUrl ? parse_url($previousUrl) : [];
    $previousHost = $previousParts['host'] ?? null;
    $previousScheme = strtolower($previousParts['scheme'] ?? '');
    $previousPort = $previousParts['port'] ?? $request->getPort();

    if (
        $previousHost
        && strcasecmp($previousHost, $request->getHost()) === 0
        && in_array($previousScheme, ['http', 'https'], true)
        && $previousPort === $request->getPort()
    ) {
        return redirect()->to($previousUrl);
    }

    return redirect()->route('beranda');

})->name('change.language');
