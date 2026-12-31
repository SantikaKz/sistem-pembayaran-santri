
@extends('layout.app')

@section('title', 'Laporan Keuangan')
@section('header-badge', 'Laporan Keuangan')

@section('content')
@php
    $rupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $tanggalCetak = \Carbon\Carbon::now()->translatedFormat('d F Y');
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER APLIKASI --}}
    <div class="rounded-3xl p-6 md:p-8 text-white shadow-lg no-print"
         style="background:linear-gradient(120deg,#681b29,#982f40 55%,#c18b48)">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <p class="text-sm text-white/75">Pondok Pesantren Ilmu Al-Qur'an</p>
                <h1 class="text-2xl md:text-3xl font-bold mt-1">Laporan Keuangan</h1>
                <p class="text-sm text-white/80 mt-2">
                    Ringkasan pemasukan, pengeluaran, dan saldo pesantren.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('laporan-keuangan.export', request()->query()) }}"
                   class="rounded-xl bg-white text-[#7b2635] px-4 py-2.5 text-sm font-bold hover:bg-amber-50">
                    ↓ Ekspor Excel
                </a>

                <button type="button" onclick="window.print()"
                        class="rounded-xl border border-white/60 bg-white/10 px-4 py-2.5 text-sm font-bold hover:bg-white/20">
                    Cetak / PDF
                </button>
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 no-print">
        <form method="GET" action="{{ route('laporan-keuangan.index') }}"
              class="flex flex-col md:flex-row md:items-end gap-4">

            <div class="w-full md:w-48">
                <label class="block text-sm font-semibold text-gray-600 mb-2">Jenis Laporan</label>
                <select name="mode" id="modeLaporan"
                        class="w-full rounded-xl border-gray-300 text-sm">
                    <option value="bulanan" {{ $mode === 'bulanan' ? 'selected' : '' }}>Laporan Bulanan</option>
                    <option value="tahunan" {{ $mode === 'tahunan' ? 'selected' : '' }}>Laporan Tahunan</option>
                </select>
            </div>

            <div class="w-full md:w-48" id="pilihanBulan">
                <label class="block text-sm font-semibold text-gray-600 mb-2">Bulan</label>
                <select name="bulan" class="w-full rounded-xl border-gray-300 text-sm">
                    @foreach($namaBulan as $nomor => $nama)
                        <option value="{{ $nomor }}" {{ $bulan == $nomor ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-36">
                <label class="block text-sm font-semibold text-gray-600 mb-2">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}"
                       min="2000" max="2100"
                       class="w-full rounded-xl border-gray-300 text-sm">
            </div>

            <button type="submit"
                    class="rounded-xl bg-[#842b3b] px-6 py-2.5 text-white text-sm font-bold hover:bg-[#681b29]">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    {{-- AREA LAPORAN --}}
    <div id="areaLaporan" class="bg-white rounded-2xl md:p-6 space-y-6">

        {{-- KOP LAPORAN TANPA LOGO --}}
        <div class="print-only kop-laporan">
            <div class="kop-identitas">
                <h2>PONDOK PESANTREN ILMU AL-QUR'AN</h2>
                <h1>RAUDLATUL JANNAH</h1>
                <p>Mayang, Kabupaten Jember, Jawa Timur</p>
            </div>

            <div class="garis-kop"></div>

            <h2 class="judul-cetak">LAPORAN KEUANGAN</h2>
            <p class="periode-cetak">
                {{ strtoupper($judulPeriode) }}
            </p>
        </div>

        {{-- JUDUL PERIODE --}}
        <div class="flex items-center justify-between flex-wrap gap-2 no-print">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $judulPeriode }}</h2>
                <p class="text-sm text-gray-500">Ringkasan keuangan pesantren</p>
            </div>

            <span class="rounded-full bg-amber-50 text-amber-800 px-4 py-2 text-xs font-bold">
                {{ $mode === 'bulanan' ? 'LAPORAN BULANAN' : 'LAPORAN TAHUNAN' }}
            </span>
        </div>

        {{-- A. RINGKASAN KEUANGAN --}}
        <section>
            <h3 class="judul-bagian">A. RINGKASAN KEUANGAN</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="kartu-ringkasan bg-slate-50 border-slate-200">
                    <p>Saldo Awal</p>
                    <strong>{{ $rupiah($saldoAwal) }}</strong>
                </div>

                <div class="kartu-ringkasan bg-emerald-50 border-emerald-200">
                    <p>Total Pemasukan</p>
                    <strong class="text-emerald-700">{{ $rupiah($totalPemasukan) }}</strong>
                </div>

                <div class="kartu-ringkasan bg-rose-50 border-rose-200">
                    <p>Total Pengeluaran</p>
                    <strong class="text-rose-700">{{ $rupiah($totalPengeluaran) }}</strong>
                </div>

                <div class="kartu-ringkasan bg-amber-50 border-amber-200">
                    <p>Saldo Akhir</p>
                    <strong class="text-amber-800">{{ $rupiah($saldoAkhir) }}</strong>
                </div>
            </div>
        </section>

        {{-- B. RINCIAN PEMASUKAN DAN PENGELUARAN --}}
        <section>
            <h3 class="judul-bagian">B. RINCIAN PEMASUKAN DAN PENGELUARAN</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div class="border rounded-xl overflow-hidden">
                    <div class="bg-emerald-50 p-3 border-b">
                        <h4 class="font-bold text-emerald-800">Rincian Pemasukan</h4>
                    </div>

                    <table class="tabel-laporan">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rincianPemasukan as $item)
                                <tr>
                                    <td>{{ $item->kategori }}</td>
                                    <td class="text-right">{{ $rupiah($item->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">Belum ada pemasukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total Pemasukan</th>
                                <th class="text-right">{{ $rupiah($totalPemasukan) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="border rounded-xl overflow-hidden">
                    <div class="bg-rose-50 p-3 border-b">
                        <h4 class="font-bold text-rose-800">Rincian Pengeluaran</h4>
                    </div>

                    <table class="tabel-laporan">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rincianPengeluaran as $item)
                                <tr>
                                    <td>{{ $item->kategori }}</td>
                                    <td class="text-right">{{ $rupiah($item->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">Belum ada pengeluaran</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total Pengeluaran</th>
                                <th class="text-right">{{ $rupiah($totalPengeluaran) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>

        {{-- C. RINGKASAN TAGIHAN --}}
        <section>
            <h3 class="judul-bagian">C. RINGKASAN TAGIHAN SANTRI</h3>

            <p class="text-xs text-gray-500 mb-3">
                Rekap tagihan berdasarkan periode laporan, tanpa menampilkan identitas santri.
            </p>

            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                    <p class="text-xs text-blue-700">Total Tagihan</p>
                    <strong class="block mt-2 text-blue-900">
                        {{ $rupiah($ringkasanTagihan->total_tagihan ?? 0) }}
                    </strong>
                </div>

                <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">
                    <p class="text-xs text-emerald-700">Sudah Dibayar</p>
                    <strong class="block mt-2 text-emerald-900">
                        {{ $rupiah($ringkasanTagihan->sudah_dibayar ?? 0) }}
                    </strong>
                </div>

                <div class="rounded-xl bg-rose-50 border border-rose-100 p-4">
                    <p class="text-xs text-rose-700">Belum Dibayar</p>
                    <strong class="block mt-2 text-rose-900">
                        {{ $rupiah($ringkasanTagihan->belum_dibayar ?? 0) }}
                    </strong>
                </div>
            </div>
        </section>

        {{-- D. REKAP TAHUNAN --}}
        @if($mode === 'tahunan')
            <section>
                <h3 class="judul-bagian">D. REKAPITULASI KEUANGAN JANUARI–DESEMBER</h3>

                <table class="tabel-laporan">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th class="text-right">Pemasukan</th>
                            <th class="text-right">Pengeluaran</th>
                            <th class="text-right">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekapBulanan as $item)
                            <tr>
                                <td>{{ $item->bulan }}</td>
                                <td class="text-right">{{ $rupiah($item->pemasukan) }}</td>
                                <td class="text-right">{{ $rupiah($item->pengeluaran) }}</td>
                                <td class="text-right font-semibold">{{ $rupiah($item->saldo) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-right">{{ $rupiah($totalPemasukan) }}</th>
                            <th class="text-right">{{ $rupiah($totalPengeluaran) }}</th>
                            <th class="text-right">{{ $rupiah($totalPemasukan - $totalPengeluaran) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </section>
        @endif

        {{-- D. RINCIAN TRANSAKSI BULANAN --}}
        @if($mode === 'bulanan')
            <section>
                <h3 class="judul-bagian">D. RINCIAN TRANSAKSI KEUANGAN</h3>

                <table class="tabel-laporan">
                    <thead>
                        <tr>
                            <th width="13%">Tanggal</th>
                            <th width="15%">Jenis</th>
                            <th width="20%">Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-right" width="18%">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($item->tipe) }}</td>
                                <td>{{ $item->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-right">{{ $rupiah($item->nominal) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @endif

        {{-- PENUTUP DAN TANDA TANGAN --}}
        <section class="bagian-tanda-tangan">
            <p class="text-sm text-gray-700">
                Demikian laporan keuangan ini dibuat sebagai bentuk pertanggungjawaban
                dan dokumentasi pengelolaan keuangan Pondok Pesantren Ilmu Al-Qur'an
                Raudlatul Jannah.
            </p>

            <div class="grid grid-cols-2 gap-8 mt-8 text-center">
                <div>
                    <p>Bendahara,</p>
                    <div class="ruang-ttd"></div>
                    <p class="nama-ttd">(........................................)</p>
                </div>

                <div>
                    <p>Mengetahui,</p>
                    <p>Pengasuh Pondok Pesantren</p>
                    <div class="ruang-ttd"></div>
                    <p class="nama-ttd">(........................................)</p>
                </div>
            </div>

            <p class="text-right text-xs mt-8">
                Mayang, {{ $tanggalCetak }}
            </p>
        </section>

        <div class="text-center text-xs text-gray-400 py-3 no-print">
            Laporan dibuat melalui Sistem Informasi Pembayaran Santri PPIQ Raudlatul Jannah.
        </div>

    </div>
</div>

<style>
.print-only {
    display: none;
}

.judul-bagian {
    font-size: 15px;
    font-weight: 800;
    color: #782637;
    padding-bottom: 9px;
    margin-bottom: 14px;
    border-bottom: 2px solid #d8c4a0;
}

.kartu-ringkasan {
    border: 1px solid;
    border-radius: 13px;
    padding: 16px;
}

.kartu-ringkasan p {
    font-size: 12px;
    color: #64748b;
}

.kartu-ringkasan strong {
    display: block;
    margin-top: 9px;
    font-size: 16px;
    font-weight: 800;
}

.tabel-laporan {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.tabel-laporan th,
.tabel-laporan td {
    border: 1px solid #dedede;
    padding: 9px 10px;
}

.tabel-laporan thead {
    background: #f5eee5;
    color: #56202b;
}

.tabel-laporan tfoot {
    background: #f8f5f0;
    font-weight: bold;
}

.ruang-ttd {
    height: 75px;
}

.nama-ttd {
    font-weight: bold;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 13mm 15mm;
    }

    body {
        background: white !important;
        color: #222 !important;
        font-family: Arial, sans-serif !important;
        font-size: 11px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body * {
        visibility: hidden;
    }

    #areaLaporan,
    #areaLaporan * {
        visibility: visible;
    }

    #areaLaporan {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: white !important;
    }

    .print-only {
        display: block !important;
    }

    .kop-laporan {
        text-align: center;
        margin-bottom: 23px;
    }

    .kop-identitas {
        text-align: center;
        padding-top: 4px;
    }

    .kop-identitas h2 {
        font-size: 15px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .kop-identitas h1 {
        font-size: 23px;
        font-weight: 900;
        color: #842b3b !important;
        letter-spacing: 2px;
        margin: 3px 0;
    }

    .kop-identitas p {
        font-size: 10px;
    }

    .garis-kop {
        border-top: 3px double #842b3b;
        margin-top: 13px;
    }

    .judul-cetak {
        font-size: 18px;
        font-weight: 900;
        margin-top: 18px;
    }

    .periode-cetak {
        font-size: 12px;
        font-weight: bold;
        margin-top: 4px;
    }

    .judul-bagian {
        color: #782637 !important;
        font-size: 12px !important;
        margin-top: 19px;
        margin-bottom: 9px;
        break-after: avoid;
    }

    .kartu-ringkasan {
        padding: 10px !important;
        border-radius: 0 !important;
        break-inside: avoid;
    }

    .kartu-ringkasan strong {
        font-size: 12px !important;
    }

    .tabel-laporan {
        font-size: 10px !important;
    }

    .tabel-laporan th,
    .tabel-laporan td {
        padding: 7px !important;
        border: 1px solid #999 !important;
    }

    .bagian-tanda-tangan {
        break-inside: avoid;
        margin-top: 25px;
    }

    .ruang-ttd {
        height: 65px;
    }

    .no-print,
    button,
    nav,
    aside,
    header {
        display: none !important;
    }

    .shadow-sm,
    .shadow-lg {
        box-shadow: none !important;
    }

    section,
    table,
    tr {
        break-inside: avoid;
    }

    .text-emerald-700,
    .text-rose-700,
    .text-amber-800,
    .text-blue-900 {
        color: #222 !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mode = document.getElementById('modeLaporan');
    const pilihanBulan = document.getElementById('pilihanBulan');

    function aturPilihanBulan() {
        pilihanBulan.style.display =
            mode.value === 'bulanan' ? '' : 'none';
    }

    mode.addEventListener('change', aturPilihanBulan);
    aturPilihanBulan();
});
</script>
@endsection
