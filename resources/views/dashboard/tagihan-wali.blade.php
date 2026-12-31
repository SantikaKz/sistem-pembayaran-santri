
@extends('layout.app')

@section('title', 'Tagihan Santri')
@section('header-badge', 'Tagihan Santri')

@section('content')
@php
    $daftarTagihan = collect($tagihan ?? []);

    $bulanAngka = [
        'Januari' => 1, 'Februari' => 2, 'Maret' => 3,
        'April' => 4, 'Mei' => 5, 'Juni' => 6,
        'Juli' => 7, 'Agustus' => 8, 'September' => 9,
        'Oktober' => 10, 'November' => 11, 'Desember' => 12
    ];

    $kunciBulan = function ($item) use ($bulanAngka) {
        return ((int) $item->tahun * 100)
            + ($bulanAngka[$item->periode] ?? 0);
    };

    $bulanSekarang = ((int) now()->format('Y') * 100)
        + (int) now()->format('n');

    $syahriah = $daftarTagihan->filter(function ($item) {
        return strtolower(trim($item->nama_jenis)) === 'syahriah';
    });

    $bulanBerjalan = $syahriah->filter(function ($item) use ($kunciBulan, $bulanSekarang) {
        return $kunciBulan($item) === $bulanSekarang;
    });

    $tunggakan = $syahriah->filter(function ($item) use ($kunciBulan, $bulanSekarang) {
        return $kunciBulan($item) < $bulanSekarang
            && $item->status !== 'lunas';
    })->sortByDesc($kunciBulan);

    $semester = $daftarTagihan->filter(function ($item) {
        return str_contains(strtolower(trim($item->nama_jenis)), 'semester');
    });

    $khusus = $daftarTagihan->filter(function ($item) {
        $nama = strtolower(trim($item->nama_jenis));
        return $nama !== 'syahriah' && !str_contains($nama, 'semester');
    });

    $kelompokTagihan = [
        ['judul' => 'Tagihan Bulan Ini', 'subjudul' => 'Kewajiban syahriah bulan berjalan', 'items' => $bulanBerjalan],
        ['judul' => 'Tunggakan Syahriah', 'subjudul' => 'Tagihan bulan sebelumnya yang belum lunas', 'items' => $tunggakan],
        ['judul' => 'Tagihan Semester', 'subjudul' => 'Rincian pembayaran semester', 'items' => $semester],
        ['judul' => 'Tagihan Khusus', 'subjudul' => 'Tagihan tambahan yang diterbitkan pengurus', 'items' => $khusus],
    ];

    $adaKelompokTampil = collect($kelompokTagihan)->contains(function ($kel) {
        return $kel['items']->isNotEmpty();
    });
@endphp

<div class="w-full space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 text-sm font-bold teks-utama hover:underline mb-2">
                <span>←</span> Kembali ke Dashboard
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama drop-shadow-sm">
                Tagihan Santri
            </h1>
            <p class="text-sm teks-lembut mt-1">
                Informasi dan rincian pembayaran santri.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-xl px-4 py-2 bg-[#FFF8E8] border border-[#E8D4A7] shadow-sm">
            <span class="text-[#9A7025]">◆</span>
            <span class="text-xs font-bold text-[#76551F]">Tahun {{ now()->format('Y') }}</span>
        </div>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold shadow-sm space-y-1">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Informasi Wali --}}
    <div class="relative overflow-hidden rounded-2xl p-5 sm:p-6 text-white shadow-lg"
         style="background: linear-gradient(120deg, #54151D 0%, #812D37 58%, #A66C50 100%);">
        <div class="absolute -right-8 -top-12 w-40 h-40 rounded-full border border-white/10"></div>
        <div class="absolute -right-2 -bottom-16 w-36 h-36 rounded-full border border-white/10"></div>
        <div class="relative">
            <div class="text-xs font-bold tracking-widest text-[#F2D9A0] uppercase">
                Informasi Wali Santri
            </div>
            <div class="text-xl sm:text-2xl font-extrabold mt-2 drop-shadow-md">
                {{ $wali->nama ?? session('nama') }}
            </div>
            <p class="text-sm text-white/80 mt-1">
                Berikut daftar tagihan yang perlu diperhatikan.
            </p>
        </div>
    </div>

    {{-- Tabel Tagihan --}}
    <form id="form-pembayaran"
          action="{{ route('pembayaran.konfirmasi') }}"
          method="POST"
          class="space-y-6">
        @csrf

        @if ($adaKelompokTampil)
            @foreach ($kelompokTagihan as $kelompok)
                @if ($kelompok['items']->isNotEmpty())
                    <section class="space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-extrabold teks-utama drop-shadow-sm">
                                    {{ $kelompok['judul'] }}
                                </h2>
                                <p class="text-xs teks-lembut mt-0.5">
                                    {{ $kelompok['subjudul'] }}
                                </p>
                            </div>
                            <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-[#F8EEDC] text-[#815C27] border border-[#E8D4A7] shadow-sm">
                                {{ $kelompok['items']->count() }} tagihan
                            </span>
                        </div>

                        <div class="rounded-xl overflow-hidden border border-[#E8D8C9] shadow-md bg-white">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[700px] text-sm">
                                    <thead>
                                        <tr class="text-white"
                                            style="background: linear-gradient(90deg, #641923, #873541);">
                                            <th class="text-left px-4 py-3 font-bold">Periode</th>
                                            <th class="text-right px-4 py-3 font-bold">Total Tagihan</th>
                                            <th class="text-right px-4 py-3 font-bold">Terbayar</th>
                                            <th class="text-right px-4 py-3 font-bold">Sisa</th>
                                            <th class="text-center px-4 py-3 font-bold">Status</th>
                                            <th class="text-center px-4 py-3 font-bold">Rincian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kelompok['items'] as $item)
                                            @php
                                                $sisaTotal = 0;
                                                $terbayarTotal = 0;

                                                foreach ($item->detail as $detail) {
                                                    $sisaTotal += max(0, $detail->nominal - $detail->jumlah_terbayar);
                                                    $terbayarTotal += $detail->jumlah_terbayar;
                                                }

                                                $statusLower = strtolower((string) $item->status);

                                                $badgeStatusClass = match ($statusLower) {
                                                    'lunas' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                    'sebagian' => 'bg-amber-100 text-amber-800 border-amber-200',
                                                    'belum_lunas' => 'bg-rose-50 text-rose-800 border-rose-200',
                                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                                };
                                            @endphp

                                            <tr class="border-t border-[#F0E5DB] odd:bg-white even:bg-[#FFFAF4] hover:bg-[#FFF3E4] transition">
                                                <td class="px-4 py-4">
                                                    <div class="font-extrabold text-[#54151D]">
                                                        {{ $item->nama_jenis }}
                                                    </div>
                                                    <div class="text-xs text-[#927D70] mt-1">
                                                        {{ $item->periode }} {{ $item->tahun }}
                                                    </div>
                                                </td>
                                                <td class="px-4 py-4 text-right font-semibold text-[#5B453D] whitespace-nowrap">
                                                    Rp{{ number_format($item->total_tagihan, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-4 text-right font-semibold text-emerald-700 whitespace-nowrap">
                                                    Rp{{ number_format($terbayarTotal, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-4 text-right font-extrabold text-[#7A2630] whitespace-nowrap">
                                                    Rp{{ number_format($sisaTotal, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-4 text-center">
                                                    <span class="inline-block px-3 py-1 rounded-full border text-xs font-extrabold {{ $badgeStatusClass }}">
                                                        {{ str_replace('_', ' ', ucfirst($item->status)) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 text-center">
                                                    <details class="group inline-block text-left">
                                                        <summary class="list-none cursor-pointer inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#D6B77A] bg-[#FFF8E8] text-[#76551F] font-extrabold text-xs shadow-sm hover:bg-[#F5E6C8] transition [&::-webkit-details-marker]:hidden">
                                                            Lihat rincian
                                                            <span class="transition-transform group-open:rotate-180">⌄</span>
                                                        </summary>

                                                        <div class="mt-3 p-3 rounded-xl border border-[#E8D8C9] bg-[#FFFCF8] shadow-inner min-w-[280px]">
                                                            <div class="text-xs font-extrabold text-[#54151D] mb-2">
                                                                Rincian Komponen
                                                            </div>

                                                            <div class="space-y-2">
                                                                @foreach ($item->detail as $detail)
                                                                    @php
                                                                        $sisa = max(0, $detail->nominal - $detail->jumlah_terbayar);
                                                                    @endphp

                                                                    <label class="flex items-center justify-between gap-3 py-2 px-2 rounded-lg border border-[#F0E5DB] bg-white hover:bg-[#FFF5E9] cursor-pointer">
                                                                        <span class="flex items-center gap-2.5 min-w-0">
                                                                            <input type="checkbox"
                                                                                   class="pilihan-tagihan w-4 h-4 rounded accent-[#741F2A] cursor-pointer disabled:cursor-not-allowed"
                                                                                   name="detail_tagihan[]"
                                                                                   value="{{ $detail->id_detail_tagihan }}"
                                                                                   data-nominal="{{ $sisa }}"
                                                                                   {{ $sisa <= 0 ? 'disabled' : '' }}>
                                                                            <span class="text-xs font-semibold text-[#513A32] {{ $sisa <= 0 ? 'line-through text-gray-400' : '' }}">
                                                                                {{ $detail->nama_komponen }}
                                                                            </span>
                                                                        </span>
                                                                        <span class="text-xs font-extrabold text-[#7A2630] whitespace-nowrap">
                                                                            Rp{{ number_format($sisa, 0, ',', '.') }}
                                                                        </span>
                                                                    </label>
                                                                @endforeach
                                                            </div>

                                                            <div class="mt-3 pt-3 border-t border-[#E8D8C9] flex justify-between gap-3 text-xs">
                                                                <span class="font-bold text-[#765E50]">Sisa tagihan</span>
                                                                <strong class="text-[#741F2A]">
                                                                    Rp{{ number_format($sisaTotal, 0, ',', '.') }}
                                                                </strong>
                                                            </div>

                                                            <button type="button"
                                                                    class="btn-pilih-semua mt-3 w-full py-2 rounded-lg text-xs font-extrabold text-white shadow-sm hover:shadow-md transition"
                                                                    style="background: linear-gradient(90deg, #6B1D28, #9A4B48);"
                                                                    onclick="pilihSemuaBulan(this, event)">
                                                                Pilih Semua Komponen
                                                            </button>
                                                        </div>
                                                    </details>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                @endif
            @endforeach
        @else
            <div class="rounded-2xl p-10 text-center border border-[#E8D8C9] bg-gradient-to-br from-[#FFFCF7] to-[#F7EBDD] shadow-md">
                <div class="text-3xl text-[#A77B43] mb-3">◇</div>
                <div class="font-extrabold text-[#54151D]">Belum Ada Tagihan</div>
                <p class="text-sm text-[#927D70] mt-1">
                    Tagihan untuk santri ini belum diterbitkan oleh pengurus.
                </p>
            </div>
        @endif

        {{-- Ringkasan Pembayaran --}}
        @if ($daftarTagihan->isNotEmpty())
            <div class="sticky bottom-3 z-20 rounded-2xl p-5 sm:p-6 border border-[#DCC18B] shadow-xl bg-white/95 backdrop-blur space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-bold text-[#927D70] uppercase tracking-wider">
                            Ringkasan Pembayaran
                        </div>
                        <span class="text-sm font-bold text-[#5B453D]">
                            Total yang akan dibayar
                        </span>
                    </div>
                    <strong id="total-pembayaran"
                            class="text-xl sm:text-2xl font-extrabold text-[#741F2A] drop-shadow-sm tabular-nums">
                        Rp0
                    </strong>
                </div>

                <button type="submit"
                        id="btn-bayar"
                        disabled
                        class="w-full py-3.5 px-5 rounded-xl text-white font-extrabold text-sm sm:text-base shadow-lg transition hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                        style="background: linear-gradient(100deg, #641923, #963E48, #A87943);">
                    Bayar Tagihan
                </button>
            </div>
        @endif
    </form>
</div>

<script>
    const checkboxTagihan = document.querySelectorAll('.pilihan-tagihan');
    const totalPembayaran = document.getElementById('total-pembayaran');
    const tombolBayar = document.getElementById('btn-bayar');

    function hitungTotal() {
        let total = 0;
        let jumlahDipilih = 0;

        checkboxTagihan.forEach(function (checkbox) {
            if (checkbox.checked) {
                total += Number(checkbox.dataset.nominal || 0);
                jumlahDipilih++;
            }
        });

        if (totalPembayaran && tombolBayar) {
            totalPembayaran.textContent = 'Rp' + total.toLocaleString('id-ID');
            tombolBayar.disabled = jumlahDipilih === 0;
        }
    }

    function pilihSemuaBulan(tombol, event) {
        event.preventDefault();
        event.stopPropagation();

        const rincian = tombol.closest('details');
        if (!rincian) return;

        const checkbox = rincian.querySelectorAll('.pilihan-tagihan:not(:disabled)');
        if (checkbox.length === 0) return;

        const semuaTerpilih = Array.from(checkbox).every(function (item) {
            return item.checked;
        });

        checkbox.forEach(function (item) {
            item.checked = !semuaTerpilih;
        });

        tombol.textContent = semuaTerpilih
            ? 'Pilih Semua Komponen'
            : 'Batalkan Pilihan';

        hitungTotal();
    }

    checkboxTagihan.forEach(function (checkbox) {
        checkbox.addEventListener('change', hitungTotal);
    });

    hitungTotal();
</script>
@endsection
