
@extends('layout.app')

@section('title', 'Dashboard Pengurus')
@section('header-badge', 'Dashboard Pengurus')

@section('content')

@php
    $formatRupiah = function ($angka) {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    };
@endphp

<style>
    .kartu-ringkasan {
        position: relative;
        overflow: hidden;
        min-height: 235px;
        border: 1px solid rgba(255,255,255,.45);
        border-radius: 20px;
        padding: 18px;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 10px 28px rgba(40,30,30,.09);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .kartu-ringkasan:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 35px rgba(40,30,30,.15);
    }

    .kartu-ringkasan::before {
        content: "";
        position: absolute;
        width: 135px;
        height: 135px;
        right: -48px;
        top: -48px;
        border-radius: 50%;
        background: rgba(255,255,255,.20);
        filter: blur(3px);
    }

    .kartu-ringkasan::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        left: -35px;
        bottom: -35px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
        filter: blur(5px);
    }

    .kartu-isi {
        position: relative;
        z-index: 2;
    }

    .kartu-ikon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(255,255,255,.23);
        border: 1px solid rgba(255,255,255,.35);
        color: white;
        font-size: 23px;
        backdrop-filter: blur(8px);
    }

    .kartu-nilai {
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.25;
    }

    @media (max-width: 1279px) {
        .kartu-ringkasan {
            min-height: 210px;
        }
    }
</style>

<div class="space-y-6">

    {{-- JADWAL SHALAT --}}
    @include('partials.jam-shalat')

    {{-- RINGKASAN KEUANGAN --}}
    <div>
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-extrabold text-gray-800">
                    Ringkasan Keuangan
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    Akumulasi seluruh transaksi pesantren
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">

            {{-- SANTRI --}}
            <div class="kartu-ringkasan bg-gradient-to-br from-[#285B91] via-[#397DB5] to-[#79B5DD] text-white">
                <div class="kartu-isi flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2">
                        <div class="kartu-ikon">♙</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-white/80">
                            SANTRI
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-sm font-semibold text-white/85">
                            Jumlah Santri Aktif
                        </p>
                        <h3 class="kartu-nilai text-3xl font-extrabold mt-3">
                            {{ number_format($jumlahSantri ?? 0, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-5">
                        <div class="border-t border-white/25 pt-3">
                            <p class="text-[11px] text-white/80">
                                Santri berstatus aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PEMASUKAN --}}
            <div class="kartu-ringkasan bg-gradient-to-br from-[#176B58] via-[#269878] to-[#75C7A1] text-white">
                <div class="kartu-isi flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2">
                        <div class="kartu-ikon">↗</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-white/80">
                            PEMASUKAN
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-sm font-semibold text-white/85">
                            Total Pemasukan
                        </p>
                        <h3 class="kartu-nilai text-xl font-extrabold mt-3">
                            {{ $formatRupiah($totalPemasukan ?? 0) }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-5">
                        <div class="border-t border-white/25 pt-3">
                            <p class="text-[11px] text-white/80">
                                Seluruh transaksi pemasukan
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PENGELUARAN --}}
            <div class="kartu-ringkasan bg-gradient-to-br from-[#A94E25] via-[#D47A3F] to-[#F2B77C] text-white">
                <div class="kartu-isi flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2">
                        <div class="kartu-ikon">↙</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-white/80">
                            PENGELUARAN
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-sm font-semibold text-white/85">
                            Total Pengeluaran
                        </p>
                        <h3 class="kartu-nilai text-xl font-extrabold mt-3">
                            {{ $formatRupiah($totalPengeluaran ?? 0) }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-5">
                        <div class="border-t border-white/25 pt-3">
                            <p class="text-[11px] text-white/80">
                                Seluruh transaksi pengeluaran
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SALDO KAS --}}
            <div class="kartu-ringkasan bg-gradient-to-br from-[#55417F] via-[#8065B0] to-[#B49BD9] text-white">
                <div class="kartu-isi flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2">
                        <div class="kartu-ikon">▣</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-white/80">
                            SALDO KAS
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-sm font-semibold text-white/85">
                            Saldo Kas Pesantren
                        </p>
                        <h3 class="kartu-nilai text-xl font-extrabold mt-3">
                            {{ $formatRupiah($saldoKas ?? 0) }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-5">
                        <div class="border-t border-white/25 pt-3">
                            <p class="text-[11px] text-white/80">
                                Pemasukan dikurangi pengeluaran
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MENUNGGU VERIFIKASI --}}
            <div class="kartu-ringkasan bg-gradient-to-br from-[#923B58] via-[#C15E7C] to-[#E99BB0] text-white">
                <div class="kartu-isi flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2">
                        <div class="kartu-ikon">◷</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-white/80">
                            PEMBAYARAN
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-sm font-semibold text-white/85">
                            Menunggu Verifikasi
                        </p>
                        <h3 class="kartu-nilai text-3xl font-extrabold mt-3">
                            {{ number_format($pembayaranMasuk ?? 0, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="mt-auto pt-5">
                        <div class="border-t border-white/25 pt-3">
                            <p class="text-[11px] text-white/80">
                                Transaksi menunggu pemeriksaan
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- GRAFIK KEUANGAN --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 shadow-sm">

        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

            <div>
                <h2 class="font-extrabold text-gray-800">
                    Statistik Keuangan
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    Pemasukan dan pengeluaran tahun ajaran {{ $tahunAjaran }}
                </p>
            </div>

            <form action="{{ route('dashboard') }}" method="GET">
                <select
                    name="tahun_ajaran"
                    onchange="this.form.submit()"
                    class="text-sm font-bold text-gray-700 bg-gray-100 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#8B2635]"
                >
                    @foreach($tahunAjaranOptions as $opsi)
                        <option value="{{ $opsi }}" {{ $tahunAjaran == $opsi ? 'selected' : '' }}>
                            {{ $opsi }}
                        </option>
                    @endforeach
                </select>
            </form>

        </div>

        <div class="relative w-full" style="height:320px;">
            <canvas id="grafikKeuangan"></canvas>
        </div>

        <p class="text-xs text-gray-400 text-center mt-3">
            Periode tahun ajaran: Mei sampai April
        </p>

    </div>

    {{-- TAGIHAN DAN PEMBAYARAN --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        {{-- TAGIHAN TERBARU --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="font-extrabold text-gray-800">
                        Tagihan Terbaru
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Tagihan yang diterbitkan
                    </p>
                </div>
                <a href="{{ route('tagihan.index') }}"
                   class="text-xs font-bold text-[#8B2635] hover:underline">
                    Lihat semua →
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($tagihanTerbaru ?? [] as $item)
                    <div class="py-3 flex justify-between items-center gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-800">
                                {{ $item->nama_santri ?? 'Santri' }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $item->nama_jenis ?? '' }}
                                · {{ $item->periode ?? '' }} {{ $item->tahun ?? '' }}
                            </p>
                        </div>
                        <span class="text-sm font-bold text-gray-800 whitespace-nowrap">
                            {{ $formatRupiah($item->total_tagihan ?? 0) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-5 text-center">
                        Belum ada tagihan terbaru.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- PEMBAYARAN TERBARU --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="font-extrabold text-gray-800">
                        Pembayaran Terbaru
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Riwayat transaksi santri
                    </p>
                </div>
                <span class="text-xs font-bold text-gray-400">
                    5 transaksi terakhir
                </span>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($pembayaranTerbaru ?? [] as $bayar)
                    <div class="py-3 flex justify-between items-center gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-800">
                                {{ $bayar->nama_santri ?? 'Santri' }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $bayar->kamar ?? '' }}
                                · {{ ucfirst($bayar->status ?? '-') }}
                            </p>
                        </div>
                        <span class="text-sm font-bold text-gray-800 whitespace-nowrap">
                            {{ $formatRupiah($bayar->total_bayar ?? 0) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-5 text-center">
                        Belum ada pembayaran terbaru.
                    </p>
                @endforelse
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikKeuangan');

    if (!canvas || typeof Chart === 'undefined') return;

    const bulan = @json($namaBulan);
    const pemasukan = @json($grafikPemasukan);
    const pengeluaran = @json($grafikPengeluaran);

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: bulan,

            datasets: [
                {
                    label: 'Pemasukan',
                    data: pemasukan,
                    backgroundColor: '#31B77A',
                    borderRadius: 6,
                    barThickness: 16
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaran,
                    backgroundColor: '#F29A58',
                    borderRadius: 6,
                    barThickness: 16
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' +
                                new Intl.NumberFormat('id-ID').format(context.raw || 0);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact'
                            }).format(value);
                        }
                    },
                    grid: {
                        color: '#F1F1F5'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>
@endpush
