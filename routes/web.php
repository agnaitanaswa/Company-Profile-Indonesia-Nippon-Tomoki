
<?php

use App\Http\Controllers\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [Controllers::class, 'beranda'])->name('beranda');

Route::get('/tentang-kami', [Controllers::class, 'tentangKami'])->name('tentang-kami');

Route::get('/layanan', [Controllers::class, 'layanan'])->name('layanan');

Route::get('/galeri', [Controllers::class, 'galeri'])->name('galeri');

Route::get('/kontak', [Controllers::class, 'kontak'])->name('kontak');

Route::get('/konsultasi-gratis', [Controllers::class, 'konsultasiGratis'])->name('konsultasi-gratis');

// Route untuk mengganti bahasa
Route::post('/change-language', function (Request $request) {
    $request->validate([
        'locale' => 'required|in:id,ja',
    ]);

    session(['locale' => $request->locale]);

    return redirect()->back();
})->name('change.language');
