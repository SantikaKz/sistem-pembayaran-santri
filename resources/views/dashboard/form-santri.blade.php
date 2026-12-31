@extends('layout.app')

@section('title', ($data ?? null) ? 'Edit Data Santri' : 'Tambah Data Santri')
@section('header-badge', 'Data Santri')

@section('content')
@php
    $isEdit = !empty($data);
    $daftarSantriLatar = collect($santri ?? $dataSantri ?? \Illuminate\Support\Facades\DB::table('santri')
        ->orderByDesc('id_santri')
        ->limit(10)
        ->get());
    $nilaiWali = old('nama_wali', old('wali_santri', $data->nama_wali ?? ($data->wali_santri ?? '')));
@endphp

<div class="relative w-full min-h-[75vh]">

    {{-- Latar Belakang Halaman Data Santri --}}
    <div class="w-full space-y-6 select-none pointer-events-none opacity-75">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-sm font-bold teks-utama">← Kembali ke Dashboard</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama mt-1.5">Data Santri</h1>
                <p class="text-sm teks-lembut mt-0.5">
                    Kelola data santri, NIS, penempatan kamar, status keaktifan, dan wali santri.
                </p>
            </div>
            <span class="px-4 py-2.5 rounded-xl btn-utama font-extrabold text-sm">+ Tambah Santri</span>
        </div>

        <div class="card-tema p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold teks-utama">Daftar Santri</h2>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold badge-emas tabular-nums">
                    {{ $daftarSantriLatar->count() }} Santri
                </span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#F3E5D8]">
                <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="badge-emas border-b border-[#EBD6C5]">
                            <th class="py-3 px-4 font-extrabold w-12">No.</th>
                            <th class="py-3 px-4 font-extrabold">NIS</th>
                            <th class="py-3 px-4 font-extrabold">Nama Santri</th>
                            <th class="py-3 px-4 font-extrabold">Kamar</th>
                            <th class="py-3 px-4 font-extrabold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E5D8]">
                        @forelse ($daftarSantriLatar as $s)
                            <tr>
                                <td class="py-3 px-4 teks-lembut tabular-nums">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4 font-semibold tabular-nums">{{ $s->nis ?? '-' }}</td>
                                <td class="py-3 px-4 font-bold text-[#2B0E0E]">{{ $s->nama_santri ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-md badge-emas text-xs font-extrabold">
                                        {{ $s->kamar ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs font-bold">{{ ucfirst($s->status ?? 'aktif') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-4 text-center text-sm teks-lembut">
                                    Belum ada data santri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Overlay Gelap + Modal Form di Depannya --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1E0606]/65 backdrop-blur-[2px]">
        <div class="w-full max-w-xl card-tema rounded-2xl overflow-hidden shadow-2xl border border-[#F4BE2A]/50 bg-white">

            {{-- Header Maroon & Gold --}}
            <div class="px-6 py-4 bg-gradient-to-r from-[#4A0E0E] to-[#6E1616] text-white flex items-center justify-between gap-3 border-b border-[#F4BE2A]/40">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold badge-emas text-[#4A0E0E] mb-1">
                        {{ $isEdit ? 'Form Edit Santri' : 'Form Tambah Santri' }}
                    </span>
                    <h2 class="text-lg font-extrabold tracking-tight">
                        {{ $isEdit ? 'Edit Data Santri' : 'Tambah Santri Baru' }}
                    </h2>
                </div>

                <a href="{{ route('santri.index') }}"
                   aria-label="Kembali ke Data Santri"
                   class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-[#FDF0C4] font-extrabold text-lg flex items-center justify-center transition">
                    ✕
                </a>
            </div>

            {{-- Form --}}
            <form action="{{ $isEdit ? route('santri.update', $data->id_santri) : route('santri.store') }}"
                  method="POST"
                  class="p-6 space-y-4 bg-white">
                @csrf

                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nis" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                            NIS
                        </label>
                        <input type="text"
                               id="nis"
                               name="nis"
                               value="{{ old('nis', $data->nis ?? '') }}"
                               placeholder="Contoh: 2026001"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                        @error('nis')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kamar" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                            Kamar
                        </label>
                        <input type="text"
                               id="kamar"
                               name="kamar"
                               value="{{ old('kamar', $data->kamar ?? '') }}"
                               placeholder="Contoh: Kamar A1"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                        @error('kamar')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="nama_santri" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        Nama Santri <span class="teks-utama">*</span>
                    </label>
                    <input type="text"
                           id="nama_santri"
                           name="nama_santri"
                           value="{{ old('nama_santri', $data->nama_santri ?? '') }}"
                           placeholder="Masukkan nama lengkap santri"
                           required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @error('nama_santri')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_wali" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        Wali Santri
                    </label>
                    <input type="text"
                           id="nama_wali"
                           name="nama_wali"
                           value="{{ $nilaiWali }}"
                           placeholder="Ketik nama wali santri"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @error('nama_wali')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                    @error('wali_santri')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-[#F3E5D8] flex items-center justify-end gap-2.5">
                    <a href="{{ route('santri.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-[#E5CEB8] bg-[#FDF0C4]/60 hover:bg-[#FDF0C4] text-[#4A0E0E] font-bold text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl btn-utama font-extrabold text-sm shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection