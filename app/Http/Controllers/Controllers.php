<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Controllers extends Controller
{
    /**
     * Nomor WhatsApp tujuan konsultasi gratis.
     * Simpan nomor asli di file .env sebagai WHATSAPP_NUMBER,
     * contoh: WHATSAPP_NUMBER=6285147474858
     */
    protected string $waNumber;

    public function __construct()
    {
        $this->waNumber = config('services.whatsapp.number', '6285188574085');
    }

    public function beranda(): View
    {
        return view('pages.home', [
            'waLink' => $this->buildWaLink(__('Halo, saya ingin konsultasi gratis mengenai program pelatihan di Nippon Tomoki Indonesia.')),
        ]);
    }

    // Halaman Galeri
    public function galeri(): View
    {
        return view('pages.galeri', [
            'waLink' => $this->buildWaLink(
                'Halo, saya ingin konsultasi gratis mengenai program pelatihan di Nippon Tomoki Indonesia.'
            ),

            'galeriImages' => [
                ['src' => 'image/kelas.jpeg', 'alt' => __('Ruang Kelas Nyaman')],
                ['src' => 'image/kelasdua.jpeg', 'alt' => __('Ruang Kelas Nyaman')],
                ['src' => 'image/km.jpeg', 'alt' => __('Kamar mandi bersih')],
                ['src' => 'image/musholla.jpeg', 'alt' => __('Ruang musholla')],
                ['src' => 'image/ngajarsatu.jpeg', 'alt' => __('Kegiatan belajar mengajar')],
                ['src' => 'image/alumnimatchingjob1.jpeg', 'alt' => __('Alumni Matching Job')],
                ['src' => 'image/alumnisatu.jpeg', 'alt' => __('Alumni Indonesia Nippon Tomoki')],
                ['src' => 'image/alumnidua.jpeg', 'alt' => __('Alumni Indonesia Nippon Tomoki')],

            ],
        ]);
    }

    public function tentangKami(): View
    {
        return view('pages.about', [
            'waLink' => $this->buildWaLink(__('Halo, saya ingin tahu lebih lanjut tentang Nippon Tomoki Indonesia.')),
        ]);
    }

    public function layanan(): View
    {
        return view('pages.services', [
            'waLink' => $this->buildWaLink(__('Halo, saya ingin bertanya tentang program/layanan pelatihan.')),
        ]);
    }

    public function kontak(): View
    {
        return view('pages.contact', [
            'waLink' => $this->buildWaLink(__('Halo, saya ingin menghubungi Nippon Tomoki Indonesia.')),
        ]);
    }

    /**
     * Redirect langsung ke WhatsApp — dipakai oleh tombol
     * "Konsultasi Gratis" di landing page.
     */
    public function konsultasiGratis(Request $request): RedirectResponse
    {
        $nama = $request->query('nama');
        $pesan = $request->query('pesan');

        $message = $nama || $pesan
            ? __('Halo, saya :name. :message', ['name' => $nama, 'message' => $pesan])
            : __('Halo, saya ingin konsultasi gratis mengenai program pelatihan di Nippon Tomoki Indonesia.');

        return redirect()->away($this->buildWaLink($message));
    }

    private function buildWaLink(string $message): string
    {
        return 'https://wa.me/'.$this->waNumber.'?text='.rawurlencode($message);
    }
}
