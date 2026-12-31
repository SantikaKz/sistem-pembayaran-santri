@extends('layout.app')

@section('title', 'Dashboard Wali Santri')
@section('header-badge', 'Wali Santri')

@section('content')
@php
    $daftarSantriWali = collect($santri ?? []);
@endphp

<div class="w-full space-y-6">

    {{-- Header Sambutan --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold badge-emas mb-1.5">
                PPIQ Raudlatul Jannah
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama">
                Selamat Datang, {{ session('nama') }}
            </h1>
            <p class="text-sm teks-lembut mt-0.5">
                Dashboard Wali Santri untuk memantau status santri, tagihan, dan informasi pembayaran.
            </p>
        </div>
    </div>

    {{-- Partials Jam Shalat --}}
    @includeIf('partials.jam-shalat')

    {{-- Informasi Status Santri --}}
    <div class="space-y-3">
        @forelse ($daftarSantriWali as $item)
            @php
                $isNonaktif = strtolower((string) ($item->status ?? 'aktif')) === 'nonaktif';
            @endphp

            @if ($isNonaktif)
                <div class="card-tema p-5 border-l-4 border-l-[#F4BE2A] bg-[#FFFDF7] space-y-2 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base font-extrabold teks-utama">
                            Informasi Status Santri
                        </h3>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 teks-utama border border-red-200">
                            Nonaktif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm text-[#2B0E0E] pt-1">
                        <p class="m-0">
                            <span class="teks-lembut">Nama Santri:</span>
                            <strong class="font-extrabold">{{ $item->nama_santri }}</strong>
                        </p>
                        <p class="m-0">
                            <span class="teks-lembut">Status:</span>
                            <strong class="font-extrabold teks-utama">Nonaktif</strong>
                        </p>
                        <p class="m-0">
                            <span class="teks-lembut">Sejak Tanggal:</span>
                            <strong class="font-extrabold tabular-nums">
                                {{ !empty($item->tanggal_nonaktif)
                                    ? date('d-m-Y', strtotime($item->tanggal_nonaktif))
                                    : 'Tanggal belum tersedia' }}
                            </strong>
                        </p>
                    </div>

                    <p class="text-xs teks-lembut pt-1 m-0">
                        Untuk informasi lebih lanjut, silakan menghubungi pengurus pesantren.
                    </p>
                </div>
            @else
                <div class="card-tema px-5 py-4 flex flex-wrap items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                        <strong class="text-sm sm:text-base font-extrabold text-[#2B0E0E]">
                            {{ $item->nama_santri }}
                        </strong>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Status Aktif
                    </span>
                </div>
            @endif
        @empty
            <div class="card-tema p-5 text-sm teks-lembut shadow-xs">
                Belum ada data santri yang terhubung dengan akun ini.
            </div>
        @endforelse
    </div>

    {{-- Layanan Wali Santri --}}
    <div class="space-y-3">
        <h2 class="text-lg font-extrabold teks-utama">Layanan Wali Santri</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- MENU TAGIHAN -->
            <a href="{{ route('tagihan.wali') }}"
               class="card-tema p-6 flex flex-col justify-between gap-4 hover:-translate-y-1 transition shadow-xs group">
                <div class="space-y-3">
                    <div class="w-14 h-14 rounded-2xl badge-emas flex items-center justify-center text-2xl shadow-2xs">
                        🧾
                    </div>
                    <h3 class="text-lg font-extrabold teks-utama">
                        Tagihan
                    </h3>
                    <p class="text-sm teks-lembut leading-relaxed m-0">
                        Lihat rincian tagihan santri, periksa status pembayaran,
                        pilih biaya yang ingin dibayar, dan lakukan pembayaran.
                    </p>
                </div>

                <div class="pt-2 text-sm font-extrabold teks-utama flex items-center gap-1.5">
                    <span>Buka Tagihan</span>
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </div>
            </a>

            <!-- MENU INFORMASI PEMBAYARAN -->
            <a href="{{ url('/informasi-pembayaran') }}"
               class="card-tema p-6 flex flex-col justify-between gap-4 hover:-translate-y-1 transition shadow-xs group">
                <div class="space-y-3">
                    <div class="w-14 h-14 rounded-2xl badge-emas flex items-center justify-center text-2xl shadow-2xs">
                        📚
                    </div>
                    <h3 class="text-lg font-extrabold teks-utama">
                        Informasi Pembayaran
                    </h3>
                    <p class="text-sm teks-lembut leading-relaxed m-0">
                        Lihat informasi biaya pondok, jadwal pembayaran,
                        serta program donasi dan wakaf.
                    </p>
                </div>

                <div class="pt-2 text-sm font-extrabold teks-utama flex items-center gap-1.5">
                    <span>Lihat Informasi</span>
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </div>
            </a>
        </div>
    </div>

</div>
@endsection