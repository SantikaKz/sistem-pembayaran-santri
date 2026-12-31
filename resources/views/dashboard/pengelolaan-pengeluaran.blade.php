
@extends('layout.app')

@section('title', 'Pengelolaan Pengeluaran')
@section('header-badge', 'Pengelolaan Pengeluaran')

@section('content')

@php
    $daftarPengeluaran = $pengeluaran ?? collect();
    $kategoriPengeluaran = $kategori ?? collect();
    $total = $totalPengeluaran ?? 0;
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl p-6 md:p-8 text-white shadow-xl"
         style="background:linear-gradient(120deg,#651b25,#982b35,#b7791f);">

        <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-40 -bottom-24 w-52 h-52 rounded-full bg-white/10"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <p class="text-white/75 text-sm font-medium">Administrasi Keuangan</p>
                <h2 class="text-2xl md:text-3xl font-extrabold mt-1">
                    Pengelolaan Pengeluaran
                </h2>
                <p class="text-white/80 text-sm mt-2">
                    Pencatatan dan pemantauan pengeluaran operasional pesantren.
                </p>
            </div>

            <button type="button"
                    onclick="bukaModalPengeluaran()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-[#81232d] font-bold shadow-lg hover:bg-amber-50 transition">
                <span class="text-xl">＋</span>
                Tambah Pengeluaran
            </button>
        </div>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="rounded-xl bg-green-50 border border-green-200 text-green-700 px-5 py-3 text-sm font-semibold">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-5 py-3 text-sm font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm">
            <p class="font-bold mb-2">Data belum berhasil disimpan:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="relative overflow-hidden rounded-2xl p-6 text-white shadow-lg"
             style="background:linear-gradient(135deg,#a34424,#e18a32);">
            <div class="absolute -right-8 -bottom-12 w-40 h-40 rounded-full bg-white/10"></div>
            <div class="relative flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-white/80">Total Pengeluaran</p>
                    <h3 class="text-3xl font-extrabold mt-3">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-white/75 mt-2">Akumulasi seluruh pengeluaran</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-3xl">
                    💸
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl p-6 text-white shadow-lg"
             style="background:linear-gradient(135deg,#234d76,#438bc1);">
            <div class="absolute -right-8 -bottom-12 w-40 h-40 rounded-full bg-white/10"></div>
            <div class="relative flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-white/80">Jumlah Transaksi</p>
                    <h3 class="text-3xl font-extrabold mt-3">
                        {{ $daftarPengeluaran->count() }}
                    </h3>
                    <p class="text-xs text-white/75 mt-2">Total pencatatan pengeluaran</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-3xl">
                    🧾
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

        <div class="p-5 md:p-6 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-extrabold text-gray-800">Riwayat Pengeluaran</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Daftar seluruh pengeluaran yang telah dicatat.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text"
                       id="cariPengeluaran"
                       placeholder="Cari keterangan..."
                       class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-red-200">

                <select id="filterKategori"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-red-200">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriPengeluaran as $item)
                        <option value="{{ strtolower($item->nama_kategori) }}">
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-sm">
                <thead>
                    <tr class="text-white" style="background:linear-gradient(90deg,#70202a,#a83232);">
                        <th class="px-5 py-4 text-left">No.</th>
                        <th class="px-5 py-4 text-left">Tanggal</th>
                        <th class="px-5 py-4 text-left">Kategori</th>
                        <th class="px-5 py-4 text-left">Keterangan</th>
                        <th class="px-5 py-4 text-right">Nominal</th>
                        <th class="px-5 py-4 text-center">Bukti</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelPengeluaran">

                    @forelse($daftarPengeluaran as $index => $item)
                        <tr class="border-b border-gray-100 hover:bg-orange-50/40 baris-pengeluaran"
                            data-kategori="{{ strtolower($item->nama_kategori) }}"
                            data-cari="{{ strtolower($item->nama_kategori.' '.$item->keterangan) }}">

                            <td class="px-5 py-4 text-gray-500">{{ $index + 1 }}</td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="px-3 py-1.5 rounded-lg bg-orange-50 text-orange-700 text-xs font-bold">
                                    {{ $item->nama_kategori }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-gray-600 max-w-xs">
                                {{ $item->keterangan ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-right font-extrabold text-red-700 whitespace-nowrap">
                                Rp{{ number_format($item->nominal, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($item->bukti_transaksi)
                                    <a href="{{ asset('storage/'.$item->bukti_transaksi) }}"
                                       target="_blank"
                                       class="inline-flex px-3 py-2 rounded-lg bg-blue-50 text-blue-700 font-bold text-xs hover:bg-blue-100">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">Tidak ada</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                <form action="{{ route('pengeluaran.destroy', $item->id_transaksi) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr id="barisKosong">
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-orange-50 flex items-center justify-center text-3xl mb-3">
                                        🗂️
                                    </div>
                                    <p class="font-bold text-gray-700">Belum Ada Data Pengeluaran</p>
                                    <p class="text-gray-400 text-xs mt-1">
                                        Data pengeluaran yang dicatat akan muncul di sini.
                                    </p>
                                    <button type="button"
                                            onclick="bukaModalPengeluaran()"
                                            class="mt-4 px-4 py-2 rounded-lg text-white text-xs font-bold shadow"
                                            style="background:#8b2635;">
                                        + Catat Pengeluaran
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="hasilKosong" class="hidden">
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            Tidak ada data yang cocok dengan pencarian.
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100 flex justify-between items-center">
            <p class="text-xs text-gray-400">Riwayat pencatatan pengeluaran</p>
            <span class="text-xs font-bold text-gray-500">
                Total: {{ $daftarPengeluaran->count() }} transaksi
            </span>
        </div>
    </div>

</div>

{{-- MODAL TAMBAH PENGELUARAN --}}
<div id="modalPengeluaran"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">

        <div class="px-6 py-5 text-white flex items-center justify-between shrink-0"
             style="background:linear-gradient(120deg,#651b25,#982b35,#b7791f);">
            <div>
                <h3 class="text-xl font-extrabold">Buat Pengeluaran Baru</h3>
                <p class="text-xs text-white/75 mt-1">Form pencatatan pengeluaran pesantren</p>
            </div>

            <button type="button"
                    onclick="tutupModalPengeluaran()"
                    class="w-9 h-9 rounded-xl bg-white/20 hover:bg-white/30 text-2xl">
                ×
            </button>
        </div>

        <form id="formPengeluaran"
              action="{{ route('pengeluaran.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-6 space-y-4 overflow-y-auto">

            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Pengeluaran</label>
                    <input type="date"
                           name="tanggal_transaksi"
                           value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                           class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori Pengeluaran</label>
                    <select name="id_kategori"
                            id="kategoriPengeluaran"
                            onchange="cekKategoriPengeluaran()"
                            class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm"
                            required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoriPengeluaran as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @if($kategoriPengeluaran->isEmpty())
                        <p class="text-xs text-red-600 mt-2">
                            Belum ada kategori pengeluaran. Tambahkan kategori terlebih dahulu di Pengelolaan Keuangan.
                        </p>
                    @endif
                </div>
            </div>

            <div id="kategoriLainnya" class="hidden">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori Lainnya</label>
                <input type="text"
                       name="kategori_lainnya"
                       value="{{ old('kategori_lainnya') }}"
                       placeholder="Masukkan nama kategori..."
                       class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nominal Pengeluaran (Rp)</label>
                <input type="number"
                       name="nominal"
                       min="1"
                       value="{{ old('nominal') }}"
                       placeholder="Contoh: 250000"
                       class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm"
                       required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Keterangan Pengeluaran</label>
                <textarea name="keterangan"
                          rows="3"
                          placeholder="Tuliskan keperluan pengeluaran..."
                          class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm resize-none"
                          required>{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Bukti Pengeluaran <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>
                <input type="file"
                       name="bukti_transaksi"
                       accept="image/jpeg,image/png,image/jpg,application/pdf"
                       class="w-full rounded-xl border border-gray-200 px-3 py-3 text-sm">
                <p class="text-xs text-gray-400 mt-1">Format gambar atau PDF, maksimal 5 MB.</p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button"
                        onclick="tutupModalPengeluaran()"
                        class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-bold text-sm">
                    Batal
                </button>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-white font-bold text-sm shadow-md hover:opacity-90"
                        style="background:linear-gradient(100deg,#7f1d1d,#a83232);">
                    Simpan Pengeluaran
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function bukaModalPengeluaran() {
        const modal = document.getElementById('modalPengeluaran');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalPengeluaran() {
        const modal = document.getElementById('modalPengeluaran');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function cekKategoriPengeluaran() {
        const select = document.getElementById('kategoriPengeluaran');
        const bagian = document.getElementById('kategoriLainnya');
        const input = bagian.querySelector('input');
        const pilihan = select.options[select.selectedIndex];
        const nama = pilihan ? pilihan.text.trim().toLowerCase() : '';

        if (nama === 'lain-lain' || nama === 'lain lain') {
            bagian.classList.remove('hidden');
            input.required = true;
        } else {
            bagian.classList.add('hidden');
            input.required = false;
            input.value = '';
        }
    }

    document.getElementById('modalPengeluaran').addEventListener('click', function(event) {
        if (event.target === this) tutupModalPengeluaran();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') tutupModalPengeluaran();
    });

    function filterPengeluaran() {
        const cari = document.getElementById('cariPengeluaran').value.toLowerCase();
        const kategori = document.getElementById('filterKategori').value.toLowerCase();
        const baris = document.querySelectorAll('.baris-pengeluaran');
        let terlihat = 0;

        baris.forEach(function(row) {
            const cocokCari = row.dataset.cari.includes(cari);
            const cocokKategori = !kategori || row.dataset.kategori === kategori;
            const tampil = cocokCari && cocokKategori;

            row.classList.toggle('hidden', !tampil);
            if (tampil) terlihat++;
        });

        const hasilKosong = document.getElementById('hasilKosong');
        if (hasilKosong) {
            hasilKosong.classList.toggle('hidden', terlihat > 0 || baris.length === 0);
        }
    }

    document.getElementById('cariPengeluaran').addEventListener('input', filterPengeluaran);
    document.getElementById('filterKategori').addEventListener('change', filterPengeluaran);

    cekKategoriPengeluaran();

    @if($errors->any())
        bukaModalPengeluaran();
    @endif
</script>

@endsection
