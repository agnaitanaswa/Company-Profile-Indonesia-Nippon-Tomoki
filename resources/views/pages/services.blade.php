@extends('layouts.app')

@section('title', __('Layanan & Program — Nippon Tomoki Indonesia'))

@section('content')

    <section class="bg-brand-sand">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <p class="text-sm font-semibold text-brand-red mb-3">{{ __('Layanan') }}</p>
            <h1 class="font-display text-4xl font-bold max-w-2xl leading-tight">
                {{ __('Program pelatihan yang mengantarmu siap kerja di Jepang') }}
            </h1>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid md:grid-cols-3 gap-8">
            @foreach ([
            [
            'name' => __('Matching Job'),
                    'desc' => __('Layanan konsultasi dan pendampingan untuk membantu calon pekerja menemukan peluang kerja yang sesuai dengan kemampuan dan minat di Jepang.'),
                    'points' => [__('Konsultasi pilihan bidang pekerjaan'), __('Pencocokan kandidat dengan lowongan kerja'), __('Pendampingan proses seleksi dan wawancara')],
            
            
            ],

                [
                    'name' => __('Program Reguler'),
                    'desc' => __('Pelatihan bahasa dan keterampilan kerja umum bagi calon pekerja migran ke berbagai sektor industri di Jepang.'),
                    'points' => [__('Kelas bahasa Jepang bertahap'), __('Simulasi wawancara kerja'), __('Bimbingan budaya kerja Jepang')],
                ],
                [
                    'name' => __('Nihongo Gakkou'),
                    'desc' => __('Kursus bahasa Jepang umum untuk pelajar maupun pekerja, dari tingkat dasar hingga persiapan uji kemampuan bahasa Jepang (JLPT).'),
                    'points' => [__('Kelas N5 sampai N3'), __('Latihan percakapan aktif'), __('Persiapan ujian JLPT')],
                ],
            ] as $program)
                <div class="rounded-2xl border border-brand-ink/10 p-8 hover:border-brand-red/40 hover:shadow-lg transition-all">
                    <h3 class="font-display text-xl font-bold mb-3">{{ $program['name'] }}</h3>
                    <p class="text-sm text-brand-gray leading-relaxed mb-5">{{ $program['desc'] }}</p>
                    <ul class="space-y-2 mb-6">
                        @foreach ($program['points'] as $point)
                            <li class="flex gap-2 text-sm text-brand-ink">
                                <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-brand-red shrink-0"></span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener"
                       class="text-sm font-semibold text-brand-red hover:text-brand-redDark">
                        {{ __('Tanya program ini') }} &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ PROSES SINGKAT ============ --}}
    <section class="bg-brand-sand">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="font-display text-2xl font-bold mb-10 text-center">{{ __('Proses pendaftaran') }}</h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
                @foreach ([
                    __('Konsultasi') => __('Diskusikan minat dan kondisimu bersama tim kami lewat WhatsApp.'),
                    __('Pendaftaran') => __('Lengkapi berkas administrasi dan pilih program yang sesuai.'),
                    __('Pelatihan') => __('Ikuti kelas bahasa dan keterampilan sesuai jadwal program.'),
                    __('Penempatan') => __('Pendampingan hingga proses keberangkatan ke Jepang.'),
                ] as $step => $desc)
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <p class="font-semibold mb-2">{{ $step }}</p>
                        <p class="text-sm text-brand-gray leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-brand-red">
        <div class="max-w-6xl mx-auto px-6 py-14 flex flex-col md:flex-row items-center justify-between gap-6 text-white text-center md:text-left">
            <h2 class="font-display text-2xl font-bold">{{ __('Belum yakin program mana yang cocok?') }}</h2>
            <a href="{{ $waLink }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 bg-white text-brand-red font-semibold px-7 py-3.5 rounded-full hover:bg-brand-sand transition-colors">
                {{ __('Konsultasi Gratis') }}
            </a>
        </div>
    </section>

@endsection
