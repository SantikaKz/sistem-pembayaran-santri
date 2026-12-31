@extends('layout.app')

@section('title', 'Data Santri')
@section('header-badge', 'Data Santri')

@section('content')
@php
    $daftarSantri = collect($santri ?? $dataSantri ?? []);

    $bukaModalTambah = $errors->any() && old('_mode_modal') === 'tambah';
    $bukaModalEdit = $errors->any() && old('_mode_modal') === 'edit';
    $editIdLama = old('_edit_id');

    try {
        $sampleUpdateUrl = route('santri.update', 0);
        $templateUrlEdit = preg_replace('/\/0(\?.*)?$/', '/__ID__$1', $sampleUpdateUrl);
    } catch (\Throwable $e) {
        $templateUrlEdit = url('/data-santri') . '/__ID__';
    }

    $editActionDefault = $editIdLama
        ? str_replace('__ID__', $editIdLama, $templateUrlEdit)
        : '';
@endphp

<div class="w-full space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold teks-utama hover:underline">
                ← Kembali ke Dashboard
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold teks-utama mt-1.5">
                Data Santri
            </h1>
            <p class="text-sm teks-lembut mt-0.5">
                Kelola data santri, NIS, penempatan kamar, wali santri, dan status keaktifan.
            </p>
        </div>

        <button type="button"
                onclick="bukaModalTambahSantri()"
                class="px-4 py-2.5 rounded-xl btn-utama font-extrabold text-sm shadow-xs transition cursor-pointer">
            + Tambah Santri
        </button>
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

    {{-- Tabel Data Santri --}}
    <div class="card-tema p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-extrabold teks-utama">Daftar Santri</h2>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold badge-emas tabular-nums">
                {{ $daftarSantri->count() }} Santri
            </span>
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#F3E5D8]">
            <table class="w-full min-w-[880px] border-collapse text-left text-sm">
                <thead>
                    <tr class="badge-emas border-b border-[#EBD6C5]">
                        <th class="py-3.5 px-4 font-extrabold w-12">No.</th>
                        <th class="py-3.5 px-4 font-extrabold">NIS</th>
                        <th class="py-3.5 px-4 font-extrabold">Nama Santri</th>
                        <th class="py-3.5 px-4 font-extrabold">Kamar</th>
                        <th class="py-3.5 px-4 font-extrabold">Wali Santri</th>
                        <th class="py-3.5 px-4 font-extrabold">Status</th>
                        <th class="py-3.5 px-4 font-extrabold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E5D8]">
                    @forelse ($daftarSantri as $s)
                        @php
                            $idSantri = $s->id_santri ?? ($s->id ?? '');
                            $nisSantri = $s->nis ?? '';
                            $namaSantri = $s->nama_santri ?? '';
                            $kamarSantri = $s->kamar ?? '';
                            $waliSantri = $s->nama_wali ?? ($s->wali_santri ?? '');
                            $statusSantri = $s->status ?? 'aktif';
                            $aktif = strtolower($statusSantri) === 'aktif';
                        @endphp
                        <tr class="hover:bg-[#FFFDF7] align-middle transition">
                            <td class="py-3.5 px-4 font-semibold teks-lembut tabular-nums">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold tabular-nums text-[#2B0E0E]">
                                {{ $nisSantri !== '' ? $nisSantri : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-[#2B0E0E]">
                                {{ $namaSantri !== '' ? $namaSantri : '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-md badge-emas text-xs font-extrabold">
                                    {{ $kamarSantri !== '' ? $kamarSantri : '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-[#2B0E0E] font-medium">
                                {{ $waliSantri !== '' ? $waliSantri : '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($aktif)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 teks-utama border border-red-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            data-id="{{ $idSantri }}"
                                            data-nis="{{ $nisSantri }}"
                                            data-nama="{{ $namaSantri }}"
                                            data-kamar="{{ $kamarSantri }}"
                                            data-wali="{{ $waliSantri }}"
                                            onclick="bukaModalEditSantri(this)"
                                            class="px-3 py-1.5 rounded-lg badge-emas font-bold text-xs hover:opacity-90 transition cursor-pointer">
                                        Edit
                                    </button>

                                    @if ($idSantri !== '')
                                        <form action="{{ route('santri.status', $idSantri) }}"
                                              method="POST"
                                              class="inline m-0"
                                              onsubmit="return confirm('Yakin ingin mengubah status santri ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-[#DFC7B0] bg-white hover:bg-[#FFFDF7] text-[#4A0E0E] font-bold text-xs transition cursor-pointer">
                                                {{ $aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-sm teks-lembut">
                                Belum ada data santri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- OVERLAY MODAL TAMBAH SANTRI --}}
<div id="modalTambahSantri"
     class="{{ $bukaModalTambah ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4 bg-[#1E0606]/65 backdrop-blur-[2px]"
     onclick="if (event.target === this) tutupModalTambahSantri()">

    <div class="w-full max-w-xl card-tema rounded-2xl overflow-hidden shadow-2xl border border-[#F4BE2A]/50 bg-white">
        <div class="px-6 py-4 bg-gradient-to-r from-[#4A0E0E] to-[#6E1616] text-white flex items-center justify-between gap-3 border-b border-[#F4BE2A]/40">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold badge-emas text-[#4A0E0E] mb-1">
                    Form Tambah Santri
                </span>
                <h2 class="text-lg font-extrabold tracking-tight">
                    Tambah Santri Baru
                </h2>
            </div>

            <button type="button"
                    onclick="tutupModalTambahSantri()"
                    aria-label="Tutup modal tambah"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-[#FDF0C4] font-extrabold text-lg flex items-center justify-center transition cursor-pointer">
                ✕
            </button>
        </div>

        <form action="{{ route('santri.store') }}"
              method="POST"
              novalidate
              class="p-6 space-y-4 bg-white">
            @csrf
            <input type="hidden" name="_mode_modal" value="tambah">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tambah_nis" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        NIS
                    </label>
                    <input type="text"
                           id="tambah_nis"
                           name="nis"
                           value="{{ $bukaModalTambah ? old('nis') : '' }}"
                           placeholder="Contoh: 2026001"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @if ($bukaModalTambah)
                        @error('nis')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="tambah_kamar" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        Kamar
                    </label>
                    <input type="text"
                           id="tambah_kamar"
                           name="kamar"
                           value="{{ $bukaModalTambah ? old('kamar') : '' }}"
                           placeholder="Contoh: Kamar A1"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @if ($bukaModalTambah)
                        @error('kamar')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            </div>

            <div>
                <label for="tambah_nama_santri" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                    Nama Santri <span class="teks-utama">*</span>
                </label>
                <input type="text"
                       id="tambah_nama_santri"
                       name="nama_santri"
                       value="{{ $bukaModalTambah ? old('nama_santri') : '' }}"
                       placeholder="Masukkan nama lengkap santri"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                @if ($bukaModalTambah)
                    @error('nama_santri')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="tambah_nama_wali" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                    Wali Santri
                </label>
                <input type="text"
                       id="tambah_nama_wali"
                       name="nama_wali"
                       value="{{ $bukaModalTambah ? old('nama_wali') : '' }}"
                       placeholder="Ketik nama wali santri"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                @if ($bukaModalTambah)
                    @error('nama_wali')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="pt-3 border-t border-[#F3E5D8] flex items-center justify-end gap-2.5">
                <button type="button"
                        onclick="tutupModalTambahSantri()"
                        class="px-4 py-2.5 rounded-xl border border-[#E5CEB8] bg-[#FDF0C4]/60 hover:bg-[#FDF0C4] text-[#4A0E0E] font-bold text-sm transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl btn-utama font-extrabold text-sm shadow-xs transition cursor-pointer">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

{{-- OVERLAY MODAL EDIT SANTRI --}}
<div id="modalEditSantri"
     class="{{ $bukaModalEdit ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4 bg-[#1E0606]/65 backdrop-blur-[2px]"
     onclick="if (event.target === this) tutupModalEditSantri()">

    <div class="w-full max-w-xl card-tema rounded-2xl overflow-hidden shadow-2xl border border-[#F4BE2A]/50 bg-white">
        <div class="px-6 py-4 bg-gradient-to-r from-[#4A0E0E] to-[#6E1616] text-white flex items-center justify-between gap-3 border-b border-[#F4BE2A]/40">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold badge-emas text-[#4A0E0E] mb-1">
                    Form Edit Santri
                </span>
                <h2 class="text-lg font-extrabold tracking-tight">
                    Edit Data Santri
                </h2>
            </div>

            <button type="button"
                    onclick="tutupModalEditSantri()"
                    aria-label="Tutup modal edit"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-[#FDF0C4] font-extrabold text-lg flex items-center justify-center transition cursor-pointer">
                ✕
            </button>
        </div>

        <form id="formEditSantri"
              action="{{ $editActionDefault }}"
              method="POST"
              novalidate
              data-action-template="{{ $templateUrlEdit }}"
              class="p-6 space-y-4 bg-white">
            @csrf
            @method('PUT')
            <input type="hidden" name="_mode_modal" value="edit">
            <input type="hidden" id="edit_id_santri" name="_edit_id" value="{{ $bukaModalEdit ? $editIdLama : '' }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_nis" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        NIS
                    </label>
                    <input type="text"
                           id="edit_nis"
                           name="nis"
                           value="{{ $bukaModalEdit ? old('nis') : '' }}"
                           placeholder="Contoh: 2026001"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @if ($bukaModalEdit)
                        @error('nis')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="edit_kamar" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                        Kamar
                    </label>
                    <input type="text"
                           id="edit_kamar"
                           name="kamar"
                           value="{{ $bukaModalEdit ? old('kamar') : '' }}"
                           placeholder="Contoh: Kamar A1"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                    @if ($bukaModalEdit)
                        @error('kamar')
                            <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            </div>

            <div>
                <label for="edit_nama_santri" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                    Nama Santri <span class="teks-utama">*</span>
                </label>
                <input type="text"
                       id="edit_nama_santri"
                       name="nama_santri"
                       value="{{ $bukaModalEdit ? old('nama_santri') : '' }}"
                       placeholder="Masukkan nama lengkap santri"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                @if ($bukaModalEdit)
                    @error('nama_santri')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="edit_nama_wali" class="block text-sm font-extrabold text-[#2B0E0E] mb-1">
                    Wali Santri
                </label>
                <input type="text"
                       id="edit_nama_wali"
                       name="nama_wali"
                       value="{{ $bukaModalEdit ? old('nama_wali') : '' }}"
                       placeholder="Ketik nama wali santri"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DFC7B0] bg-[#FFFDF7] text-sm text-[#2B0E0E] focus:outline-none focus:ring-2 focus:ring-[#6E1616]/30 focus:border-[#6E1616]">
                @if ($bukaModalEdit)
                    @error('nama_wali')
                        <p class="text-xs font-bold teks-utama mt-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="pt-3 border-t border-[#F3E5D8] flex items-center justify-end gap-2.5">
                <button type="button"
                        onclick="tutupModalEditSantri()"
                        class="px-4 py-2.5 rounded-xl border border-[#E5CEB8] bg-[#FDF0C4]/60 hover:bg-[#FDF0C4] text-[#4A0E0E] font-bold text-sm transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl btn-utama font-extrabold text-sm shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setScrollLock(locked) {
        document.body.classList.toggle('overflow-hidden', locked);
    }

    function bukaModalTambahSantri() {
        const modal = document.getElementById('modalTambahSantri');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setScrollLock(true);
    }

    function tutupModalTambahSantri() {
        const modal = document.getElementById('modalTambahSantri');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        setScrollLock(false);
    }

    function bangunUrlEditSantri(id, template) {
        if (!id) return '';
        if (template && template.includes('__ID__')) {
            return template.replace('__ID__', encodeURIComponent(id));
        }
        return '{{ url('/data-santri') }}/' + encodeURIComponent(id);
    }

    function bukaModalEditSantri(btn) {
        const modal = document.getElementById('modalEditSantri');
        const form = document.getElementById('formEditSantri');
        if (!modal || !form || !btn) return;

        const id = btn.getAttribute('data-id') || '';
        const nis = btn.getAttribute('data-nis') || '';
        const nama = btn.getAttribute('data-nama') || '';
        const kamar = btn.getAttribute('data-kamar') || '';
        const wali = btn.getAttribute('data-wali') || '';

        const template = form.getAttribute('data-action-template') || '';
        form.action = bangunUrlEditSantri(id, template);

        document.getElementById('edit_id_santri').value = id;
        document.getElementById('edit_nis').value = nis;
        document.getElementById('edit_nama_santri').value = nama;
        document.getElementById('edit_kamar').value = kamar;
        document.getElementById('edit_nama_wali').value = wali;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setScrollLock(true);
    }

    function tutupModalEditSantri() {
        const modal = document.getElementById('modalEditSantri');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        setScrollLock(false);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const formEdit = document.getElementById('formEditSantri');
        if (formEdit) {
            formEdit.addEventListener('submit', function (e) {
                const idVal = document.getElementById('edit_id_santri')?.value || '';
                const template = formEdit.getAttribute('data-action-template') || '';
                if (!formEdit.action || formEdit.action.includes('__ID__')) {
                    if (idVal) {
                        formEdit.action = bangunUrlEditSantri(idVal, template);
                    } else {
                        e.preventDefault();
                        alert('ID santri tidak ditemukan. Tutup modal lalu klik Edit kembali.');
                    }
                }
            });
        }

        @if ($bukaModalTambah || $bukaModalEdit)
            setScrollLock(true);
        @endif
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupModalTambahSantri();
            tutupModalEditSantri();
        }
    });
</script>
@endsection