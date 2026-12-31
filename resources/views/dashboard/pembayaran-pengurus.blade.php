@extends('layout.app')

@section('title', 'Pemeriksaan Pembayaran')
@section('header-badge', 'Pembayaran Santri')

@section('content')
@php
    $daftarPembayaran = collect($pembayaran ?? []);
    $menunggu = $daftarPembayaran->where('status', 'menunggu');
    $selesai = $daftarPembayaran->whereIn('status', ['lunas', 'ditolak']);
@endphp

<div class="w-full space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold teks-utama hover:underline">
                ← Kembali ke Dashboard
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama mt-1.5">
                Pemeriksaan Pembayaran Santri
            </h1>
            <p class="text-sm teks-lembut mt-0.5">
                Periksa pembayaran yang diajukan oleh Wali Santri beserta identitas kamar santri.
            </p>
        </div>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 teks-utama text-sm font-semibold">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Menunggu Pemeriksaan --}}
    <div class="card-tema p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-extrabold">Menunggu Pemeriksaan</h2>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold badge-emas tabular-nums">
                {{ $menunggu->count() }} Pengajuan
            </span>
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#F3E5D8]">
            <table class="w-full min-w-[940px] border-collapse text-left text-sm">
                <thead>
                    <tr class="badge-emas border-b border-[#EBD6C5]">
                        <th class="py-3.5 px-4 font-extrabold w-12">No.</th>
                        <th class="py-3.5 px-4 font-extrabold">Data Santri & Wali</th>
                        <th class="py-3.5 px-4 font-extrabold">Rincian Tagihan</th>
                        <th class="py-3.5 px-4 font-extrabold">Metode & Bukti</th>
                        <th class="py-3.5 px-4 font-extrabold">Total Bayar</th>
                        <th class="py-3.5 px-4 font-extrabold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E5D8]">
                    @forelse ($menunggu as $item)
                        @php
                            $namaSantri = $item->nama_santri ?? ($item->santri->nama_santri ?? '-');
                            $nisSantri = $item->nis ?? ($item->santri->nis ?? '-');
                            $kamarSantri = $item->kamar ?? ($item->santri->kamar ?? '-');
                            $namaWali = $item->nama_wali ?? '-';
                            $tglBayar = !empty($item->tanggal_pembayaran)
                                ? \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y H:i')
                                : '-';
                        @endphp
                        <tr class="hover:bg-[#FFFDF7] align-top transition">
                            <td class="py-4 px-4 font-semibold teks-lembut tabular-nums">
                                {{ $loop->iteration }}
                            </td>

                            <td class="py-4 px-4 space-y-1">
                                <p class="font-extrabold text-[#2B0E0E]">{{ $namaSantri }}</p>
                                <p class="text-xs teks-lembut tabular-nums">NIS: {{ $nisSantri }}</p>
                                <p class="text-xs">
                                    <span class="inline-block px-2 py-0.5 rounded-md badge-emas font-bold">
                                        Kamar: {{ $kamarSantri }}
                                    </span>
                                </p>
                                <p class="text-xs teks-lembut">Wali: {{ $namaWali }}</p>
                                <p class="text-[11px] teks-lembut tabular-nums">{{ $tglBayar }}</p>
                            </td>

                            <td class="py-4 px-4">
                                <div class="space-y-1.5">
                                    @forelse ($item->rincian ?? [] as $r)
                                        <div class="flex items-center justify-between gap-3 text-xs bg-[#FFFDF7] border border-[#F3E5D8] rounded-lg px-2.5 py-1.5">
                                            <div>
                                                <span class="font-bold text-[#2B0E0E]">{{ $r->nama_komponen ?? '-' }}</span>
                                                <span class="teks-lembut">({{ $r->periode ?? '' }} {{ $r->tahun ?? '' }})</span>
                                            </div>
                                            <span class="font-bold tabular-nums whitespace-nowrap">
                                                Rp {{ number_format((float) ($r->nominal_bayar ?? 0), 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @empty
                                        <span class="text-xs teks-lembut">Tidak ada rincian</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="py-4 px-4 space-y-1.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-extrabold badge-emas">
                                    {{ strtoupper($item->metode ?? '-') }}
                                </span>

                                @if (($item->metode ?? '') === 'transfer')
                                    @if (!empty($item->bukti_pembayaran))
                                        <div>
                                            <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                               target="_blank"
                                               class="inline-flex items-center gap-1 text-xs font-bold teks-utama hover:underline">
                                                Lihat Bukti ↗
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-xs font-semibold teks-utama">Bukti belum ada</p>
                                    @endif
                                @else
                                    <p class="text-xs teks-lembut max-w-[180px]">
                                        Pastikan uang tunai sudah diterima pengurus.
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-4 font-extrabold teks-utama tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) ($item->total_bayar ?? 0), 0, ',', '.') }}
                            </td>

                            <td class="py-4 px-4">
                                <div class="flex flex-col sm:flex-row lg:flex-col gap-2">
                                    <form action="{{ route('pembayaran.proses', $item->id_pembayaran) }}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('Yakin ingin mengonfirmasi pembayaran ini?')">
                                        @csrf
                                        <input type="hidden" name="aksi" value="konfirmasi">
                                        <button type="submit"
                                                class="w-full px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition cursor-pointer">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <form action="{{ route('pembayaran.proses', $item->id_pembayaran) }}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">
                                        @csrf
                                        <input type="hidden" name="aksi" value="tolak">
                                        <button type="submit"
                                                class="w-full px-3.5 py-2 rounded-lg btn-utama font-bold text-xs transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-sm teks-lembut">
                                Belum ada pembayaran yang menunggu pemeriksaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Riwayat Pembayaran Lengkap --}}
    <div class="card-tema p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-extrabold">Riwayat Pembayaran</h2>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold badge-emas tabular-nums">
                {{ $selesai->count() }} Riwayat
            </span>
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#F3E5D8]">
            <table class="w-full min-w-[920px] border-collapse text-left text-sm">
                <thead>
                    <tr class="badge-emas border-b border-[#EBD6C5]">
                        <th class="py-3.5 px-4 font-extrabold w-12">No.</th>
                        <th class="py-3.5 px-4 font-extrabold">Tanggal</th>
                        <th class="py-3.5 px-4 font-extrabold">Santri & NIS</th>
                        <th class="py-3.5 px-4 font-extrabold">Kamar</th>
                        <th class="py-3.5 px-4 font-extrabold">Rincian Tagihan</th>
                        <th class="py-3.5 px-4 font-extrabold">Metode</th>
                        <th class="py-3.5 px-4 font-extrabold">Total Bayar</th>
                        <th class="py-3.5 px-4 font-extrabold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E5D8]">
                    @forelse ($selesai as $item)
                        @php
                            $namaSantri = $item->nama_santri ?? ($item->santri->nama_santri ?? '-');
                            $nisSantri = $item->nis ?? ($item->santri->nis ?? '-');
                            $kamarSantri = $item->kamar ?? ($item->santri->kamar ?? '-');
                            $tglBayar = !empty($item->tanggal_pembayaran)
                                ? \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y H:i')
                                : '-';
                        @endphp
                        <tr class="hover:bg-[#FFFDF7] align-top transition">
                            <td class="py-3.5 px-4 font-semibold teks-lembut tabular-nums">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-3.5 px-4 text-xs teks-lembut tabular-nums whitespace-nowrap">
                                {{ $tglBayar }}
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-[#2B0E0E]">{{ $namaSantri }}</p>
                                <p class="text-xs teks-lembut tabular-nums">NIS: {{ $nisSantri }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-md badge-emas text-xs font-extrabold">
                                    {{ $kamarSantri }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="space-y-1">
                                    @forelse ($item->rincian ?? [] as $r)
                                        <p class="text-xs text-[#2B0E0E]">
                                            <span class="font-semibold">{{ $r->nama_komponen ?? '-' }}</span>
                                            <span class="teks-lembut">({{ $r->periode ?? '' }} {{ $r->tahun ?? '' }})</span>
                                        </p>
                                    @empty
                                        <span class="text-xs teks-lembut">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3.5 px-4 teks-lembut font-semibold text-xs">
                                {{ strtoupper($item->metode ?? '-') }}
                            </td>
                            <td class="py-3.5 px-4 font-bold teks-utama tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) ($item->total_bayar ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if (($item->status ?? '') === 'lunas')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 teks-utama border border-red-200">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-sm teks-lembut">
                                Belum ada riwayat pembayaran yang diproses.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection