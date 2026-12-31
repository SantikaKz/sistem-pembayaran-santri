@extends('layout.app')

@section('title', 'Metode Pembayaran')
@section('header-badge', 'Metode Pembayaran')

@section('content')
@php
    $daftarDetail = collect($detail ?? []);
    $metodeTerpilih = old('metode', '');
@endphp

<div class="w-full max-w-3xl mx-auto space-y-6">

    {{-- Header & Navigasi Kembali --}}
    <div>
        <a href="{{ route('tagihan.wali') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold teks-utama hover:underline">
            <span>←</span>
            <span>Kembali ke Tagihan</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama mt-1.5">
            Metode Pembayaran
        </h1>
        <p class="text-sm teks-lembut mt-0.5">
            Periksa kembali tagihan sebelum melakukan pembayaran.
        </p>
    </div>

    {{-- Alert Error Validasi --}}
    @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 teks-utama text-sm font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Card Utama --}}
    <div class="card-tema p-5 sm:p-7 shadow-xs space-y-6">

        {{-- Total Pembayaran --}}
        <div class="p-5 rounded-2xl bg-[#FFFDF7] border border-[#EBD6C5]">
            <span class="text-xs font-bold uppercase tracking-wide teks-lembut">
                Total Pembayaran
            </span>
            <strong class="block text-2xl sm:text-3xl font-extrabold teks-utama mt-1.5 tabular-nums">
                Rp {{ number_format($total ?? 0, 0, ',', '.') }}
            </strong>
        </div>

        {{-- Rincian Tagihan --}}
        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold teks-utama">
                Rincian Tagihan
            </h2>

            <div class="divide-y divide-[#F3E5D8] border-y border-[#F3E5D8]">
                @forelse ($daftarDetail as $item)
                    <div class="flex items-center justify-between gap-4 py-3.5 text-sm">
                        <div>
                            <strong class="block font-extrabold text-[#2B0E0E]">
                                {{ $item->nama_komponen }}
                            </strong>
                            <span class="text-xs teks-lembut">
                                {{ $item->periode }} {{ $item->tahun }}
                            </span>
                        </div>

                        <div class="font-extrabold teks-utama tabular-nums whitespace-nowrap">
                            Rp {{ number_format($item->sisa ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="py-4 text-sm teks-lembut">
                        Tidak ada rincian tagihan terpilih.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Form Metode Pembayaran --}}
        <form action="{{ route('pembayaran.simpan') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            <div class="space-y-3">
                <h2 class="text-base sm:text-lg font-extrabold teks-utama">
                    Pilih Metode Pembayaran
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative block p-5 rounded-2xl border-2 border-[#E5CEB8] bg-white hover:border-[#6E1616] hover:bg-[#FFFDF7] transition cursor-pointer has-[:checked]:border-[#6E1616] has-[:checked]:bg-[#FFFDF7]">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="w-11 h-11 rounded-xl badge-emas flex items-center justify-center text-xl font-extrabold">
                                ↗
                            </div>
                            <input type="radio"
                                   name="metode"
                                   value="transfer"
                                   onchange="aturUpload()"
                                   {{ $metodeTerpilih === 'transfer' ? 'checked' : '' }}
                                   required
                                   class="w-5 h-5 accent-emerald-600 cursor-pointer">
                        </div>

                        <strong class="block text-base font-extrabold text-[#2B0E0E]">
                            Transfer Bank
                        </strong>
                        <p class="text-xs teks-lembut leading-relaxed mt-1 m-0">
                            Bayar melalui rekening bank dan unggah bukti transfer.
                        </p>
                    </label>

                    <label class="relative block p-5 rounded-2xl border-2 border-[#E5CEB8] bg-white hover:border-[#6E1616] hover:bg-[#FFFDF7] transition cursor-pointer has-[:checked]:border-[#6E1616] has-[:checked]:bg-[#FFFDF7]">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="w-11 h-11 rounded-xl badge-emas flex items-center justify-center text-xl font-extrabold">
                                ▣
                            </div>
                            <input type="radio"
                                   name="metode"
                                   value="tunai"
                                   onchange="aturUpload()"
                                   {{ $metodeTerpilih === 'tunai' ? 'checked' : '' }}
                                   class="w-5 h-5 accent-emerald-600 cursor-pointer">
                        </div>

                        <strong class="block text-base font-extrabold text-[#2B0E0E]">
                            Tunai
                        </strong>
                        <p class="text-xs teks-lembut leading-relaxed mt-1 m-0">
                            Bayar secara langsung kepada pengurus pesantren.
                        </p>
                    </label>
                </div>
            </div>

            {{-- Upload Bukti Transfer --}}
            <div id="bagian-upload"
                 class="{{ $metodeTerpilih === 'transfer' ? 'block' : 'hidden' }} p-4 sm:p-5 rounded-2xl bg-[#FFFDF7] border border-dashed border-[#C98A8E] space-y-2">
                <label for="bukti_pembayaran" class="block text-sm font-extrabold text-[#2B0E0E]">
                    Unggah Bukti Transfer
                </label>

                <input type="file"
                       name="bukti_pembayaran"
                       id="bukti_pembayaran"
                       accept="image/jpeg,image/png,image/jpg"
                       class="block w-full text-xs sm:text-sm text-[#2B0E0E] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-[#FDF0C4] file:text-[#4A0E0E] hover:file:bg-[#F4BE2A]/40 cursor-pointer">

                <p class="text-xs teks-lembut m-0">
                    Format JPG atau PNG. Ukuran maksimal 2 MB.
                </p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a href="{{ route('tagihan.wali') }}"
                   class="px-5 py-3.5 rounded-xl border border-[#E5CEB8] bg-[#FDF0C4]/60 hover:bg-[#FDF0C4] text-[#4A0E0E] font-extrabold text-sm text-center transition">
                    Kembali
                </a>

                <button type="submit"
                        class="flex-1 py-3.5 px-6 rounded-xl btn-utama font-extrabold text-sm sm:text-base shadow-xs transition cursor-pointer">
                    Konfirmasi Pembayaran
                </button>
            </div>

        </form>

    </div>

</div>

<script>
    function aturUpload() {
        const metode = document.querySelector('input[name="metode"]:checked');
        const bagianUpload = document.getElementById('bagian-upload');
        const bukti = document.getElementById('bukti_pembayaran');

        if (!bagianUpload || !bukti) return;

        if (metode && metode.value === 'transfer') {
            bagianUpload.classList.remove('hidden');
            bagianUpload.classList.add('block');
            bukti.required = true;
        } else {
            bagianUpload.classList.add('hidden');
            bagianUpload.classList.remove('block');
            bukti.required = false;
            bukti.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', aturUpload);
</script>
@endsection