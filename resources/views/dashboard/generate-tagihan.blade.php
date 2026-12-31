
@extends('layout.app')

@section('title', 'Pengelolaan Tagihan')
@section('header-badge', 'Pengelolaan Tagihan')

@section('content')
@php
    $masterRutin = $jenisTagihan->filter(function ($jenis) {
        return in_array(strtolower(trim($jenis->nama_jenis)), [
            'syahriah', 'semester 1', 'semester 2'
        ]);
    })->values();

    $jenisManual = $jenisTagihan->reject(function ($jenis) {
        return in_array(strtolower(trim($jenis->nama_jenis)), [
            'syahriah', 'semester 1', 'semester 2'
        ]);
    })->values();

    // Tahun ajaran dimulai bulan Mei
    $tanggalSekarang = now();

    if ($tanggalSekarang->month >= 5) {
        $tahunMulai = $tanggalSekarang->year;
    } else {
        $tahunMulai = $tanggalSekarang->year - 1;
    }

    $tahunSelesai = $tahunMulai + 1;
@endphp

<style>
    .modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(25, 12, 14, 0.65);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
    }

    .modal-overlay.hidden {
        display: none;
    }

    .modal-box {
        width: 100%;
        max-width: 850px;
        max-height: 88vh;
        overflow-y: auto;
        border-radius: 20px;
        background: white;
        box-shadow: 0 25px 80px rgba(0,0,0,0.3);
        animation: modalMasuk 0.22s ease-out;
    }

    .modal-box.modal-manual {
        max-width: 900px;
    }

    .modal-box::-webkit-scrollbar {
        width: 7px;
    }

    .modal-box::-webkit-scrollbar-thumb {
        background: #c9a66b;
        border-radius: 10px;
    }

    @keyframes modalMasuk {
        from {
            opacity: 0;
            transform: translateY(15px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    body.modal-terbuka {
        overflow: hidden;
    }
</style>

<div class="max-w-7xl mx-auto space-y-6 pb-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-[#8B3039] hover:text-[#5D171D] mb-3">
                <span>←</span> Kembali ke Dashboard
            </a>

            <h1 class="text-2xl font-extrabold text-[#5D171D]">
                Pengelolaan Tagihan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola master tagihan, komponen, dan penerbitan tagihan santri.
            </p>
        </div>

        {{-- TAHUN AJARAN --}}
        <div class="flex items-center gap-3 rounded-2xl border border-[#E9D9B7]
                    bg-gradient-to-br from-[#FFFDF7] to-[#F5EBD5]
                    shadow-sm px-5 py-3">
            <div class="w-11 h-11 rounded-xl bg-[#8B3039] text-white
                        flex items-center justify-center text-xl shadow-md">
                📅
            </div>

            <div>
                <p class="text-xs text-[#94794D] font-medium">Tahun Ajaran</p>
                <p class="font-extrabold text-[#6E2028] text-lg">
                    {{ $tahunMulai }}/{{ $tahunSelesai }}
                </p>
                <p class="text-[11px] text-gray-500 mt-0.5">
                    Mei {{ $tahunMulai }} – April {{ $tahunSelesai }}
                </p>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm shadow-sm">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm shadow-sm">
            <p class="font-bold mb-1">Periksa kembali data berikut:</p>
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- TIGA KARTU RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        {{-- MASTER RUTIN --}}
        <div class="relative overflow-hidden rounded-2xl p-5 text-white
                    bg-gradient-to-br from-[#641B23] via-[#92333E] to-[#C36B70]
                    border border-white/30 shadow-lg">

            <div class="absolute -right-8 -top-10 w-36 h-36 rounded-full bg-white/15 blur-2xl"></div>
            <div class="absolute right-16 bottom-0 w-20 h-20 rounded-full bg-[#F4D99A]/20 blur-xl"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <p class="text-sm text-white/80 font-medium">Master Tagihan Rutin</p>
                    <h2 class="text-4xl font-extrabold mt-3">
                        {{ $masterRutin->count() }}
                    </h2>
                    <p class="text-xs text-white/75 mt-2">
                        Jenis tagihan terdaftar
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md
                            border border-white/30 flex items-center justify-center text-2xl">
                    📋
                </div>
            </div>

            <div class="relative z-10 mt-5 pt-3 border-t border-white/20">
                <p class="text-xs text-white/75">Syahriah dan tagihan semester</p>
            </div>
        </div>

        {{-- TAGIHAN DITERBITKAN --}}
        <div class="relative overflow-hidden rounded-2xl p-5 text-white
                    bg-gradient-to-br from-[#806323] via-[#B18A3E] to-[#D9B96F]
                    border border-white/30 shadow-lg">

            <div class="absolute -right-8 -top-10 w-36 h-36 rounded-full bg-white/20 blur-2xl"></div>
            <div class="absolute right-16 bottom-0 w-20 h-20 rounded-full bg-white/20 blur-xl"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <p class="text-sm text-white/85 font-medium">Tagihan Diterbitkan</p>
                    <h2 class="text-4xl font-extrabold mt-3">
                        {{ $jumlahOtomatis }}
                    </h2>
                    <p class="text-xs text-white/80 mt-2">
                        Hasil proses terakhir
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md
                            border border-white/30 flex items-center justify-center text-2xl">
                    📑
                </div>
            </div>

            <div class="relative z-10 mt-5 pt-3 border-t border-white/25">
                <p class="text-xs text-white/80">Tagihan baru yang berhasil dibuat</p>
            </div>
        </div>

        {{-- PERIODE --}}
        <div class="relative overflow-hidden rounded-2xl p-5 text-white
                    bg-gradient-to-br from-[#176B58] via-[#258C70] to-[#65B99A]
                    border border-white/30 shadow-lg">

            <div class="absolute -right-8 -top-10 w-36 h-36 rounded-full bg-white/20 blur-2xl"></div>
            <div class="absolute right-16 bottom-0 w-20 h-20 rounded-full bg-white/15 blur-xl"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <p class="text-sm text-white/85 font-medium">Periode Tahun Ajaran</p>
                    <h2 class="text-3xl font-extrabold mt-3">Mei - April</h2>
                    <p class="text-xs text-white/80 mt-2">
                        Siklus tahun ajaran pesantren
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md
                            border border-white/30 flex items-center justify-center text-2xl">
                    🗓️
                </div>
            </div>

            <div class="relative z-10 mt-5 pt-3 border-t border-white/25">
                <p class="text-xs text-white/80">Syahriah dan tagihan semester</p>
            </div>
        </div>

    </div>

    {{-- PANEL GENERATE TAGIHAN --}}
    <div class="relative overflow-hidden rounded-2xl shadow-xl
                bg-gradient-to-r from-[#57151D] via-[#812630] to-[#A94C4C]
                border border-[#B77B73]/40">

        <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute right-1/3 bottom-0 w-40 h-40 rounded-full bg-[#E7C77D]/15 blur-3xl"></div>

        <div class="relative z-10 p-6 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div class="flex gap-4 items-start">
                    <div class="w-12 h-12 shrink-0 rounded-xl bg-white/15 backdrop-blur-md
                                border border-white/25 flex items-center justify-center text-2xl">
                        ⚡
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold text-white">
                            Penerbitan Tagihan Rutin
                        </h2>

                        <p class="text-sm text-white/80 mt-2 max-w-xl">
                            Terbitkan tagihan Syahriah, Semester 1, dan Semester 2
                            untuk seluruh santri aktif.
                        </p>

                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-xs px-3 py-1 rounded-full bg-white/15 text-white border border-white/20">
                                Syahriah · Mei-April
                            </span>
                            <span class="text-xs px-3 py-1 rounded-full bg-white/15 text-white border border-white/20">
                                Semester 1 · Mei
                            </span>
                            <span class="text-xs px-3 py-1 rounded-full bg-white/15 text-white border border-white/20">
                                Semester 2 · November
                            </span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('tagihan.generate-rutin') }}" method="POST"
                      onsubmit="return confirm('Terbitkan tagihan rutin untuk seluruh santri aktif? Tagihan yang sudah ada tidak akan dibuat ulang.')">
                    @csrf

                    <button type="submit"
                            class="w-full lg:w-auto px-6 py-3.5 rounded-xl
                                   bg-gradient-to-r from-[#F3DDA7] to-[#CDA052]
                                   text-[#572027] font-extrabold text-sm
                                   shadow-lg hover:shadow-xl hover:-translate-y-1
                                   transition duration-200">
                        ⚡ Generate Tagihan
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- MASTER TAGIHAN RUTIN --}}
    <div class="bg-white rounded-2xl border border-[#E8E0D4] shadow-lg overflow-hidden">

        <div class="px-5 sm:px-6 py-5 border-b border-[#EAE2D7]
                    bg-gradient-to-r from-[#FFFCF6] to-[#F7F0E5]">

            <div>
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-[#812630] text-white
                                flex items-center justify-center shadow-sm">
                        <span>▤</span>
                    </div>

                    <h2 class="font-extrabold text-[#5D171D] text-lg">
                        Daftar Master Tagihan
                    </h2>
                </div>

                <p class="text-xs text-gray-500 mt-2">
                    Atur komponen dan nominal untuk penerbitan tagihan rutin berikutnya.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gradient-to-r from-[#641B23] via-[#852D36] to-[#A34B4F] text-white">
                    <tr>
                        <th class="px-5 py-4 font-bold">No.</th>
                        <th class="px-5 py-4 font-bold">Nama Tagihan</th>
                        <th class="px-5 py-4 font-bold">Kategori Periode</th>
                        <th class="px-5 py-4 font-bold text-right">Total Nominal</th>
                        <th class="px-5 py-4 font-bold text-center">Komponen</th>
                        <th class="px-5 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($masterRutin as $index => $jenis)

                        <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-[#FCFAF6]' }}
                                   hover:bg-[#FFF1E9] transition duration-200">

                            <td class="px-5 py-4 text-gray-500 font-medium">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                                bg-gradient-to-br from-[#F6E7D0] to-[#E9D1AC]
                                                text-[#75242C] font-bold shadow-sm">
                                        {{ strtoupper(substr($jenis->nama_jenis, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-gray-800">
                                            {{ $jenis->nama_jenis }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $jenis->keterangan ?: 'Master tagihan rutin' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if(strtolower(trim($jenis->nama_jenis)) === 'syahriah')
                                    <span class="inline-flex px-3 py-1.5 rounded-full
                                                 bg-blue-50 text-blue-700 border border-blue-100
                                                 text-xs font-semibold">
                                        Bulanan
                                    </span>
                                @elseif(strtolower(trim($jenis->nama_jenis)) === 'semester 1')
                                    <span class="inline-flex px-3 py-1.5 rounded-full
                                                 bg-purple-50 text-purple-700 border border-purple-100
                                                 text-xs font-semibold">
                                        Semester Ganjil
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1.5 rounded-full
                                                 bg-amber-50 text-amber-700 border border-amber-100
                                                 text-xs font-semibold">
                                        Semester Genap
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <span class="font-extrabold text-[#76242D]">
                                    Rp {{ number_format($jenis->total_nominal, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-8
                                             px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700
                                             text-xs font-bold">
                                    {{ $jenis->komponen->count() }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <button type="button"
                                        onclick="bukaModal('modalDetail-{{ $jenis->id_jenis }}')"
                                        class="px-4 py-2.5 rounded-xl
                                               bg-gradient-to-r from-[#76232B] to-[#B65B5D]
                                               text-white text-xs font-bold shadow-md
                                               hover:shadow-lg hover:-translate-y-0.5
                                               transition duration-200 whitespace-nowrap">
                                    Kelola Detail <span class="ml-1">↗</span>
                                </button>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                Belum ada master tagihan rutin.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL KELOLA DETAIL SETIAP MASTER --}}
    @foreach($masterRutin as $jenis)

        <div id="modalDetail-{{ $jenis->id_jenis }}"
             class="modal-overlay hidden"
             onclick="tutupModalLuar(event, 'modalDetail-{{ $jenis->id_jenis }}')">

            <div class="modal-box" onclick="event.stopPropagation()">

                {{-- HEADER MODAL --}}
                <div class="sticky top-0 z-20 px-5 sm:px-6 py-4
                            bg-gradient-to-r from-[#641B23] via-[#852D36] to-[#A34B4F]
                            text-white flex items-center justify-between gap-3">

                    <div>
                        <p class="text-xs text-white/70">Pengelolaan Master Tagihan</p>
                        <h2 class="text-lg font-extrabold mt-1">
                            {{ $jenis->nama_jenis }}
                        </h2>
                    </div>

                    <button type="button"
                            onclick="tutupModal('modalDetail-{{ $jenis->id_jenis }}')"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25
                                   text-white text-xl flex items-center justify-center">
                        ×
                    </button>
                </div>

                <div class="p-5 sm:p-6 space-y-5 bg-[#FCFAF6]">

                    {{-- INFORMASI JENIS --}}
                    <div class="bg-white rounded-xl border border-[#E8DDCB] shadow-sm p-4">

                        <h3 class="font-bold text-[#6E2028] text-sm mb-3">
                            Informasi Jenis Tagihan
                        </h3>

                        <form action="{{ route('tagihan.jenis.update', $jenis->id_jenis) }}"
                              method="POST"
                              class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Nama Jenis
                                </label>

                                <input type="text" name="nama_jenis"
                                       value="{{ $jenis->nama_jenis }}"
                                       required maxlength="100"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#B77978] outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Keterangan
                                </label>

                                <input type="text" name="keterangan"
                                       value="{{ $jenis->keterangan }}"
                                       maxlength="255"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#B77978] outline-none">
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit"
                                        class="px-4 py-2.5 rounded-lg bg-[#76232B]
                                               text-white text-xs font-bold hover:bg-[#57151D]">
                                    Simpan Informasi
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- KOMPONEN --}}
                    <div class="bg-white rounded-xl border border-[#E8DDCB] shadow-sm p-4">

                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div>
                                <h3 class="font-bold text-[#6E2028] text-sm">
                                    Rincian Komponen
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    Perubahan nominal berlaku untuk tagihan yang diterbitkan berikutnya.
                                </p>
                            </div>

                            <span class="text-xs bg-[#F7EEDC] text-[#806323]
                                         rounded-full px-3 py-1 font-bold whitespace-nowrap">
                                {{ $jenis->komponen->count() }} Komponen
                            </span>
                        </div>

                        @forelse($jenis->komponen as $komponen)

                            <div class="rounded-xl border border-gray-200 p-3 mb-3
                                        hover:border-[#D6B77D] transition">

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">

                                    <form action="{{ route('tagihan.komponen.update', $komponen->id_komponen) }}"
                                          method="POST"
                                          class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-9 gap-3 items-end">
                                        @csrf
                                        @method('PUT')

                                        <div class="sm:col-span-5">
                                            <label class="block text-xs text-gray-500 mb-1">
                                                Nama Komponen
                                            </label>

                                            <input type="text" name="nama_komponen"
                                                   value="{{ $komponen->nama_komponen }}"
                                                   required maxlength="150"
                                                   class="w-full border rounded-lg px-3 py-2.5 text-sm">
                                        </div>

                                        <div class="sm:col-span-4">
                                            <label class="block text-xs text-gray-500 mb-1">
                                                Nominal (Rp)
                                            </label>

                                            <input type="number" name="nominal"
                                                   value="{{ (int) $komponen->nominal }}"
                                                   min="0" step="1" required
                                                   class="w-full border rounded-lg px-3 py-2.5 text-sm">
                                        </div>

                                        <div class="sm:col-span-9">
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-lg bg-blue-700
                                                           text-white text-xs font-bold hover:bg-blue-800">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>

                                    <form action="{{ route('tagihan.komponen.destroy', $komponen->id_komponen) }}"
                                          method="POST"
                                          class="lg:col-span-3"
                                          onsubmit="return confirm('Hapus komponen ini? Jika sudah digunakan dalam tagihan, sistem akan menolak penghapusan.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full px-3 py-2.5 rounded-lg
                                                       bg-red-50 text-red-700 border border-red-100
                                                       text-xs font-bold hover:bg-red-100">
                                            Hapus Komponen
                                        </button>
                                    </form>

                                </div>
                            </div>

                        @empty
                            <p class="text-sm text-gray-500 py-3">
                                Belum ada komponen.
                            </p>
                        @endforelse
                    </div>

                    {{-- TAMBAH KOMPONEN --}}
                    <div class="bg-white rounded-xl border border-[#E8DDCB] shadow-sm p-4">

                        <h3 class="font-bold text-[#6E2028] text-sm mb-1">
                            Tambah Komponen Baru
                        </h3>

                        <p class="text-xs text-gray-500 mb-4">
                            Tambahkan rincian biaya baru ke dalam {{ $jenis->nama_jenis }}.
                        </p>

                        <form action="{{ route('tagihan.komponen.store', $jenis->id_jenis) }}"
                              method="POST"
                              class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            @csrf

                            <div class="sm:col-span-5">
                                <label class="block text-xs text-gray-500 mb-1">
                                    Nama Komponen
                                </label>

                                <input type="text" name="nama_komponen"
                                       required maxlength="150"
                                       placeholder="Contoh: Konsumsi"
                                       class="w-full border rounded-lg px-3 py-2.5 text-sm">
                            </div>

                            <div class="sm:col-span-4">
                                <label class="block text-xs text-gray-500 mb-1">
                                    Nominal (Rp)
                                </label>

                                <input type="number" name="nominal"
                                       min="0" step="1" required
                                       placeholder="Contoh: 100000"
                                       class="w-full border rounded-lg px-3 py-2.5 text-sm">
                            </div>

                            <div class="sm:col-span-3">
                                <button type="submit"
                                        class="w-full px-4 py-2.5 rounded-lg
                                               bg-gradient-to-r from-[#806323] to-[#B18A3E]
                                               text-white text-xs font-bold shadow-sm hover:opacity-90">
                                    + Tambah Komponen
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-lg bg-blue-50 border border-blue-100
                                px-4 py-3 text-xs text-blue-800">
                        <strong>Informasi:</strong>
                        Perubahan master hanya menjadi acuan tagihan berikutnya.
                        Tagihan lama tetap menggunakan salinan nama dan nominal saat diterbitkan.
                    </div>

                </div>

                {{-- FOOTER MODAL --}}
                <div class="sticky bottom-0 bg-white border-t border-gray-100
                            px-5 py-3 flex justify-end">
                    <button type="button"
                            onclick="tutupModal('modalDetail-{{ $jenis->id_jenis }}')"
                            class="px-5 py-2.5 rounded-xl bg-gray-100
                                   text-gray-700 text-xs font-bold hover:bg-gray-200">
                        Tutup
                    </button>
                </div>

            </div>
        </div>

    @endforeach

    {{-- TOMBOL PENERBITAN TAGIHAN MANUAL --}}
    <div class="bg-white rounded-2xl border border-[#E8E0D4] shadow-lg overflow-hidden">

        <div class="px-5 sm:px-6 py-5 bg-gradient-to-r from-[#FFFCF6] to-[#F6EEDF]
                    flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br
                            from-[#806323] to-[#C69A4E] text-white
                            flex items-center justify-center text-xl shadow-md">
                    ✚
                </div>

                <div>
                    <h2 class="font-extrabold text-[#5D171D]">
                        Penerbitan Tagihan Manual
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Buat tagihan khusus seperti seragam, akhirussanah, dan kegiatan.
                    </p>
                </div>
            </div>

            <button type="button"
                    onclick="bukaModal('modalTagihanManual')"
                    class="px-5 py-3 rounded-xl
                           bg-gradient-to-r from-[#806323] to-[#C69A4E]
                           text-white text-sm font-extrabold shadow-md
                           hover:shadow-lg hover:-translate-y-0.5 transition">
                + Buat Tagihan Baru
            </button>
        </div>
    </div>

    {{-- MODAL PENERBITAN TAGIHAN MANUAL --}}
    <div id="modalTagihanManual"
         class="modal-overlay hidden"
         onclick="tutupModalLuar(event, 'modalTagihanManual')">

        <div class="modal-box modal-manual" onclick="event.stopPropagation()">

            {{-- HEADER MODAL --}}
            <div class="sticky top-0 z-20 px-5 sm:px-6 py-4
                        bg-gradient-to-r from-[#641B23] via-[#852D36] to-[#A34B4F]
                        text-white flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs text-white/70">Pengelolaan Tagihan</p>
                    <h2 class="text-lg font-extrabold mt-1">
                        Penerbitan Tagihan Manual
                    </h2>
                </div>

                <button type="button"
                        onclick="tutupModal('modalTagihanManual')"
                        class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25
                               text-white text-xl flex items-center justify-center">
                    ×
                </button>
            </div>

            <div class="p-5 sm:p-6 space-y-4">

                <div class="rounded-xl bg-amber-50 border border-amber-200
                            px-4 py-3 text-xs text-amber-800">
                    Tagihan manual diterbitkan hanya ketika diperlukan.
                    Tagihan ini tidak ikut dalam proses generate rutin.
                </div>

                <form action="{{ route('tagihan.generate') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- PILIH JENIS --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">
                            Pilihan Jenis Tagihan
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            @if($jenisManual->count() > 0)
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-gray-200
                                              hover:border-[#B18A3E] hover:bg-[#FFFDF8] cursor-pointer">
                                    <input type="radio" name="pilihan_jenis" value="lama"
                                           onchange="aturJenisTagihan()">
                                    <span>
                                        <span class="block text-sm font-bold text-gray-800">
                                            Gunakan Jenis yang Sudah Ada
                                        </span>
                                        <span class="block text-xs text-gray-500 mt-1">
                                            Gunakan master tagihan manual sebelumnya.
                                        </span>
                                    </span>
                                </label>
                            @endif

                            <label class="flex items-center gap-3 p-4 rounded-xl border border-gray-200
                                          hover:border-[#B18A3E] hover:bg-[#FFFDF8] cursor-pointer">
                                <input type="radio" name="pilihan_jenis" value="baru"
                                       {{ $jenisManual->count() == 0 ? 'checked' : '' }}
                                       onchange="aturJenisTagihan()">
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">
                                        Buat Jenis Tagihan Baru
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Buat master khusus baru.
                                    </span>
                                </span>
                            </label>

                        </div>
                    </div>

                    {{-- JENIS LAMA --}}
                    @if($jenisManual->count() > 0)
                        <div id="jenisLama" class="rounded-xl border border-gray-200 p-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Pilih Jenis Tagihan
                            </label>

                            <select name="id_jenis" id="id_jenis"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                                <option value="">Pilih jenis tagihan</option>

                                @foreach($jenisManual as $jenis)
                                    <option value="{{ $jenis->id_jenis }}">
                                        {{ $jenis->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="id_jenis" value="">
                    @endif

                    {{-- JENIS BARU --}}
                    <div id="jenisBaru"
                         class="{{ $jenisManual->count() > 0 ? 'hidden' : '' }}
                                rounded-xl border border-[#E8D4A9] bg-gradient-to-br
                                from-[#FFFDF7] to-[#F8F0DF] p-4 sm:p-5 space-y-4">

                        <div>
                            <h3 class="font-extrabold text-[#6E2028]">
                                Data Jenis Tagihan Baru
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Masukkan nama tagihan utama terlebih dahulu.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Nama Jenis Tagihan
                            </label>

                            <input type="text" name="nama_jenis_baru" id="nama_jenis_baru"
                                   maxlength="100"
                                   placeholder="Contoh: Seragam"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Keterangan
                            </label>

                            <textarea name="keterangan_baru" rows="2"
                                      placeholder="Keterangan tagihan..."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"></textarea>
                        </div>

                        <div class="border-t border-[#E6D9C0] pt-4">

                            <div class="flex flex-col sm:flex-row sm:items-center
                                        sm:justify-between gap-2 mb-3">
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm">
                                        Komponen Tagihan
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Jika hanya satu biaya, cukup isi satu komponen.
                                    </p>
                                </div>

                                <button type="button" onclick="tambahKomponenBaru()"
                                        class="px-3 py-2 rounded-lg bg-[#806323]
                                               text-white text-xs font-bold hover:opacity-90">
                                    + Tambah Komponen
                                </button>
                            </div>

                            <div id="daftarKomponenBaru" class="space-y-3">

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2
                                            komponen-baru bg-white p-3 rounded-xl border border-[#E8DDCB]">

                                    <div class="sm:col-span-6">
                                        <label class="block text-xs text-gray-500 mb-1">
                                            Nama Komponen
                                        </label>

                                        <input type="text" name="komponen_baru[0][nama]"
                                               placeholder="Contoh: Seragam"
                                               class="w-full border rounded-lg px-3 py-2.5 text-sm">
                                    </div>

                                    <div class="sm:col-span-5">
                                        <label class="block text-xs text-gray-500 mb-1">
                                            Nominal (Rp)
                                        </label>

                                        <input type="number" name="komponen_baru[0][nominal]"
                                               min="0" step="1"
                                               placeholder="Contoh: 250000"
                                               class="w-full border rounded-lg px-3 py-2.5 text-sm">
                                    </div>

                                    <div class="sm:col-span-1 flex items-end">
                                        <button type="button" onclick="hapusKomponenBaru(this)"
                                                class="w-full px-2 py-2.5 rounded-lg bg-red-50
                                                       text-red-700 text-sm font-bold">
                                            ×
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- PERIODE --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Periode Tagihan
                            </label>

                            <input type="text" name="periode" required maxlength="30"
                                   value="{{ old('periode') }}"
                                   placeholder="Contoh: Desember atau Kegiatan"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Tahun
                            </label>

                            <input type="number" name="tahun" required min="1901" max="2155"
                                   value="{{ old('tahun', date('Y')) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Tanggal Dibuat
                            </label>

                            <input type="date" name="tanggal_dibuat" required
                                   value="{{ old('tanggal_dibuat', date('Y-m-d')) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                        </div>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button"
                                onclick="tutupModal('modalTagihanManual')"
                                class="px-5 py-3 rounded-xl bg-gray-100
                                       text-gray-700 text-sm font-bold hover:bg-gray-200">
                            Batal
                        </button>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl
                                       bg-gradient-to-r from-[#641B23] to-[#A34B4F]
                                       text-white text-sm font-extrabold shadow-lg
                                       hover:shadow-xl hover:-translate-y-0.5
                                       transition duration-200">
                            Terbitkan Tagihan →
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<script>
    // MEMBUKA MODAL
    function bukaModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('hidden');
        document.body.classList.add('modal-terbuka');
    }

    // MENUTUP MODAL
    function tutupModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('hidden');

        if (!document.querySelector('.modal-overlay:not(.hidden)')) {
            document.body.classList.remove('modal-terbuka');
        }
    }

    // MENUTUP KETIKA AREA LUAR MODAL DIKLIK
    function tutupModalLuar(event, id) {
        if (event.target.id === id) {
            tutupModal(id);
        }
    }

    // MENUTUP DENGAN TOMBOL ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-overlay:not(.hidden)').forEach(function(modal) {
                tutupModal(modal.id);
            });
        }
    });

    // MENGATUR PILIHAN JENIS TAGIHAN MANUAL
    function aturJenisTagihan() {
        const pilihan = document.querySelector('input[name="pilihan_jenis"]:checked');

        if (!pilihan) return;

        const lama = document.getElementById('jenisLama');
        const baru = document.getElementById('jenisBaru');
        const selectLama = document.getElementById('id_jenis');
        const namaBaru = document.getElementById('nama_jenis_baru');

        if (pilihan.value === 'baru') {
            if (lama) lama.classList.add('hidden');
            if (baru) baru.classList.remove('hidden');

            if (selectLama) selectLama.required = false;
            if (namaBaru) namaBaru.required = true;
        } else {
            if (lama) lama.classList.remove('hidden');
            if (baru) baru.classList.add('hidden');

            if (selectLama) selectLama.required = true;
            if (namaBaru) namaBaru.required = false;
        }
    }

    // MENAMBAHKAN KOMPONEN TAGIHAN BARU
    let nomorKomponenBaru = 1;

    function tambahKomponenBaru() {
        const daftar = document.getElementById('daftarKomponenBaru');

        if (!daftar) return;

        const baris = document.createElement('div');

        baris.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 komponen-baru bg-white p-3 rounded-xl border border-[#E8DDCB]';

        baris.innerHTML = `
            <div class="sm:col-span-6">
                <label class="block text-xs text-gray-500 mb-1">Nama Komponen</label>
                <input type="text"
                       name="komponen_baru[${nomorKomponenBaru}][nama]"
                       placeholder="Nama komponen"
                       required
                       class="w-full border rounded-lg px-3 py-2.5 text-sm">
            </div>

            <div class="sm:col-span-5">
                <label class="block text-xs text-gray-500 mb-1">Nominal (Rp)</label>
                <input type="number"
                       name="komponen_baru[${nomorKomponenBaru}][nominal]"
                       min="0" step="1"
                       placeholder="Nominal (Rp)"
                       required
                       class="w-full border rounded-lg px-3 py-2.5 text-sm">
            </div>

            <div class="sm:col-span-1 flex items-end">
                <button type="button" onclick="hapusKomponenBaru(this)"
                        class="w-full px-2 py-2.5 rounded-lg bg-red-50 text-red-700 text-sm font-bold">
                    ×
                </button>
            </div>
        `;

        daftar.appendChild(baris);
        nomorKomponenBaru++;
    }

    // MENGHAPUS KOMPONEN BARU
    function hapusKomponenBaru(tombol) {
        const daftar = document.getElementById('daftarKomponenBaru');

        if (!daftar) return;

        if (daftar.querySelectorAll('.komponen-baru').length <= 1) {
            alert('Minimal harus ada satu komponen.');
            return;
        }

        tombol.closest('.komponen-baru').remove();
    }

    document.addEventListener('DOMContentLoaded', function () {
        aturJenisTagihan();
    });
</script>
@endsection
