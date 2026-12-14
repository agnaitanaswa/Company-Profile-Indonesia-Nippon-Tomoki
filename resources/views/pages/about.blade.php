@extends('layouts.app')

@section('title', __('Tentang Kami — Nippon Tomoki Indonesia'))

@section('content')

    <section class="bg-brand-sand">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <p class="text-sm font-semibold text-brand-red mb-3">{{ __('Tentang Kami') }}</p>
            <h1 class="font-display text-4xl font-bold max-w-2xl leading-tight">
                {{ __('Lembaga pelatihan yang membentuk tenaga kerja siap Jepang') }}
            </h1>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-14 items-start">
        <div>
            <img src="{{ asset('image/p1.png') }}"
                 alt="{{ __('Kelas pelatihan bahasa Jepang') }}" class="rounded-[1.5rem] w-full h-96 object-cover shadow-xl">
        </div>
        <div>
            <h2 class="font-display text-2xl font-bold mb-4">{{ __('Visi Kami') }}</h2>
            <p class="text-brand-gray leading-relaxed mb-8">
                {{ __('Menjadi lembaga pelatihan kerja terdepan yang mencetak SDM Indonesia berkompeten, berkepribadian, dan mampu bersaing di pasar kerja internasional, khususnya Jepang.') }}
            </p>

            <h2 class="font-display text-2xl font-bold mb-4">{{ __('Misi Kami') }}</h2>
            <ul class="space-y-3 text-brand-gray leading-relaxed">
                <li class="flex gap-3">
                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-brand-red shrink-0"></span>
                    {{ __('Menyelenggarakan pelatihan bahasa dan budaya Jepang berbasis kompetensi.') }}
                </li>
                <li class="flex gap-3">
                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-brand-red shrink-0"></span>
                    {{ __('Mendampingi peserta dari persiapan dokumen hingga keberangkatan.') }}
                </li>
                <li class="flex gap-3">
                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-brand-red shrink-0"></span>
                    {{ __('Bekerja sama dengan mitra kerja resmi dan legal di Jepang.') }}
                </li>
                <li class="flex gap-3">
                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-brand-red shrink-0"></span>
                    {{ __('Membangun kepribadian dan etos kerja lulusan yang profesional.') }}
                </li>
            </ul>
        </div>
    </section>

    {{-- ============ NILAI / KEUNGGULAN ============ --}}
    <section class="bg-brand-sand">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="font-display text-2xl font-bold mb-10 text-center">{{ __('Mengapa memilih kami') }}</h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
                @foreach ([
                    __('Siap Bersaing Global') => __('Mencetak lulusan yang siap bersaing di pasar kerja global, khususnya Jepang.'),
                    __('Legal & Terpercaya') => __('Lembaga pelatihan resmi yang telah terdaftar dan beroperasi sesuai regulasi pemerintah.'),
                    __('Program Inovatif') => __('Mengembangkan program pelatihan yang inovatif dan berbasis kompetensi.'),
                    __('Instruktur Berpengalaman') => __('Tim pengajar profesional yang ahli dalam pendidikan bahasa Jepang.'),
                ] as $title => $desc)
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="h-10 w-10 rounded-full bg-brand-red/10 flex items-center justify-center mb-4">
                            <span class="h-3 w-3 rounded-full bg-brand-red"></span>
                        </div>
                        <p class="font-semibold mb-2">{{ $title }}</p>
                        <p class="text-sm text-brand-gray leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-brand-red">
        <div class="max-w-6xl mx-auto px-6 py-14 flex flex-col md:flex-row items-center justify-between gap-6 text-white text-center md:text-left">
            <h2 class="font-display text-2xl font-bold">{{ __('Ingin tahu lebih lanjut tentang kami?') }}</h2>
            <a href="{{ $waLink }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 bg-white text-brand-red font-semibold px-7 py-3.5 rounded-full hover:bg-brand-sand transition-colors">
                {{ __('Konsultasi Gratis') }}
            </a>
        </div>
    </section>

@endsection
