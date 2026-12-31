
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">

    {{-- CARD SELAMAT DATANG --}}
    <div class="xl:col-span-5 relative overflow-hidden rounded-3xl p-6 sm:p-7
                flex flex-col justify-between min-h-[245px]
                border border-[#D9B77B]/50
                bg-gradient-to-br from-[#5C1720] via-[#812B35] to-[#A34B43]
                shadow-[0_12px_30px_rgba(92,23,32,0.20)]">

        {{-- Ornamen --}}
        <div class="absolute -right-12 -top-16 w-56 h-56 rounded-full
                    border-[25px] border-white/5"></div>
        <div class="absolute right-10 -bottom-24 w-52 h-52 rounded-full
                    bg-[#E8BD70]/10 blur-2xl"></div>

        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full
                         bg-[#F5D99D]/15 border border-[#F5D99D]/30
                         text-[#FFE5A8] text-xs font-bold tracking-wide">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F4C66A]"></span>
                @yield('dashboard-label', 'Dashboard Pengurus')
            </span>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-5 leading-tight">
                Selamat Datang,
                <span class="block text-[#F8D78F] mt-1">
                    {{ session('nama') }}
                </span>
            </h1>

            <p class="text-sm text-white/75 mt-3 leading-relaxed">
                @yield('dashboard-subtitle', "PP Ilmu Al-Qur'an Raudlatul Jannah")
            </p>
        </div>

        <div class="relative z-10 mt-6 pt-4 border-t border-white/15
                    flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-2 text-white/85">
                <span class="text-lg">📅</span>
                <span id="tanggal-masehi" class="text-xs sm:text-sm font-medium">
                    Memuat tanggal...
                </span>
            </div>

            <span id="jam-wib"
                  class="px-3.5 py-2 rounded-xl
                         bg-[#F5D99D] text-[#641B25]
                         font-extrabold text-sm tabular-nums shadow-md">
                --:--:-- WIB
            </span>
        </div>
    </div>


    {{-- CARD JADWAL SHOLAT --}}
    <div class="xl:col-span-7 relative overflow-hidden rounded-3xl p-6 sm:p-7
                border border-white/15
                bg-gradient-to-br from-[#172F2B] via-[#205047] to-[#28665A]
                shadow-[0_12px_30px_rgba(23,47,43,0.22)]">

        {{-- Ornamen --}}
        <div class="absolute -right-14 -top-20 w-60 h-60 rounded-full
                    border-[30px] border-white/[0.04]"></div>
        <div class="absolute left-1/2 -bottom-28 w-64 h-64 rounded-full
                    bg-[#D9B66D]/10 blur-3xl"></div>

        <div class="relative z-10">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🕌</span>
                        <p class="text-[11px] uppercase tracking-[0.18em]
                                  text-[#E8C77E] font-extrabold">
                            Jadwal Shalat & Waktu WIB
                        </p>
                    </div>

                    <h2 class="text-lg sm:text-xl font-extrabold text-white mt-2">
                        PP IQ Raudlatul Jannah
                    </h2>
                    <p class="text-xs text-white/60 mt-1">
                        Jadwal shalat hari ini
                    </p>
                </div>

                <span id="sorotan-shalat"
                      class="px-3.5 py-2 rounded-xl
                             bg-[#E8C77E]/15 border border-[#E8C77E]/30
                             text-[#FFE5A8] text-xs font-bold">
                    Waktu Shalat WIB
                </span>
            </div>


            {{-- KOTAK WAKTU SHOLAT --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">

                <button type="button"
                        onclick="sorotShalat('Subuh', this)"
                        class="shalat-slot group rounded-2xl p-3.5 text-center
                               bg-[#E8C77E] text-[#452B15]
                               border border-[#F7DFA9]
                               shadow-lg transition-all duration-200
                               hover:-translate-y-1">

                    <p class="text-xs font-bold">Subuh</p>
                    <p id="sholat-subuh"
                       class="text-xl font-extrabold mt-2 tabular-nums">
                        03.32
                    </p>
                </button>


                <button type="button"
                        onclick="sorotShalat('Dzuhur', this)"
                        class="shalat-slot group rounded-2xl p-3.5 text-center
                               bg-white/[0.09] border border-white/15
                               text-white transition-all duration-200
                               hover:bg-white/20 hover:-translate-y-1">

                    <p class="text-xs font-semibold text-white/75">Dzuhur</p>
                    <p id="sholat-dzuhur"
                       class="text-xl font-extrabold mt-2 tabular-nums">
                        11.13
                    </p>
                </button>


                <button type="button"
                        onclick="sorotShalat('Ashar', this)"
                        class="shalat-slot group rounded-2xl p-3.5 text-center
                               bg-white/[0.09] border border-white/15
                               text-white transition-all duration-200
                               hover:bg-white/20 hover:-translate-y-1">

                    <p class="text-xs font-semibold text-white/75">Ashar</p>
                    <p id="sholat-ashar"
                       class="text-xl font-extrabold mt-2 tabular-nums">
                        14.38
                    </p>
                </button>


                <button type="button"
                        onclick="sorotShalat('Maghrib', this)"
                        class="shalat-slot group rounded-2xl p-3.5 text-center
                               bg-white/[0.09] border border-white/15
                               text-white transition-all duration-200
                               hover:bg-white/20 hover:-translate-y-1">

                    <p class="text-xs font-semibold text-white/75">Maghrib</p>
                    <p id="sholat-maghrib"
                       class="text-xl font-extrabold mt-2 tabular-nums">
                        17.30
                    </p>
                </button>


                <button type="button"
                        onclick="sorotShalat('Isya', this)"
                        class="shalat-slot col-span-2 sm:col-span-1
                               group rounded-2xl p-3.5 text-center
                               bg-white/[0.09] border border-white/15
                               text-white transition-all duration-200
                               hover:bg-white/20 hover:-translate-y-1">

                    <p class="text-xs font-semibold text-white/75">Isya</p>
                    <p id="sholat-isya"
                       class="text-xl font-extrabold mt-2 tabular-nums">
                        18.46
                    </p>
                </button>

            </div>


            <div class="mt-5 pt-4 border-t border-white/15
                        flex flex-wrap items-center justify-between gap-2">

                <p class="text-xs text-white/65">
                    Pilih waktu shalat untuk melihat sorotan jadwal
                </p>

                <span class="text-xs text-[#E8C77E] font-semibold">
                    ● Jadwal harian
                </span>
            </div>

        </div>
    </div>
</div>


@pushOnce('scripts')
<script>
    let jadwalHariIni = {
        Subuh: '03.32',
        Dzuhur: '11.13',
        Ashar: '14.38',
        Maghrib: '17.30',
        Isya: '18.46'
    };

    let modeManual = false;

    function jamKeMenit(jamStr) {
        const bersihkan = String(jamStr).trim().replace(':', '.');
        const [jam, menit] = bersihkan.split('.').map(Number);

        if (Number.isNaN(jam) || Number.isNaN(menit)) return null;

        return (jam * 60) + menit;
    }

    function applySorotanElement(targetBtn) {
        document.querySelectorAll('.shalat-slot').forEach(el => {
            el.classList.remove(
                'bg-[#E8C77E]',
                'text-[#452B15]',
                'border-[#F7DFA9]',
                'shadow-lg',
                '-translate-y-1'
            );

            el.classList.add(
                'bg-white/[0.09]',
                'border-white/15',
                'text-white'
            );

            const label = el.querySelector('p:first-child');

            if (label) {
                label.className = 'text-xs font-semibold text-white/75';
            }
        });

        if (targetBtn) {
            targetBtn.classList.remove(
                'bg-white/[0.09]',
                'border-white/15',
                'text-white'
            );

            targetBtn.classList.add(
                'bg-[#E8C77E]',
                'text-[#452B15]',
                'border-[#F7DFA9]',
                'shadow-lg',
                '-translate-y-1'
            );

            const label = targetBtn.querySelector('p:first-child');

            if (label) {
                label.className = 'text-xs font-extrabold text-[#452B15]';
            }
        }
    }

    function sorotShalat(nama, btn, dariOtomatis = false) {
        if (!dariOtomatis) {
            modeManual = true;
        }

        let targetBtn = btn;

        if (!targetBtn) {
            document.querySelectorAll('.shalat-slot').forEach(el => {
                const labelText = el.querySelector('p:first-child')?.textContent?.trim();

                if (labelText === nama) {
                    targetBtn = el;
                }
            });
        }

        applySorotanElement(targetBtn);

        const urutan = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
        const idx = urutan.indexOf(nama);
        const berikutnya = idx >= 0 && idx < urutan.length - 1
            ? urutan[idx + 1]
            : 'Subuh';

        const jamBerikutnya = jadwalHariIni[berikutnya] || '';
        const badge = document.getElementById('sorotan-shalat');

        if (badge) {
            badge.textContent = jamBerikutnya
                ? `Sorotan ${nama} • Berikutnya ${berikutnya} (${jamBerikutnya})`
                : `Sorotan ${nama}`;
        }
    }

    function sinkronkanJadwalDenganWaktu() {
        const now = new Date();
        const menitSekarang = (now.getHours() * 60) + now.getMinutes();

        const urutan = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
        let aktif = 'Subuh';

        for (let i = 0; i < urutan.length; i++) {
            const nama = urutan[i];
            const menitSlot = jamKeMenit(jadwalHariIni[nama]);

            if (menitSlot !== null && menitSekarang >= menitSlot) {
                aktif = nama;
            }
        }

        if (!modeManual) {
            sorotShalat(aktif, null, true);
        }
    }

    function updateWaktu() {
        const now = new Date();

        const tglEl = document.getElementById('tanggal-masehi');
        const jamEl = document.getElementById('jam-wib');

        if (tglEl) {
            tglEl.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        if (jamEl) {
            jamEl.textContent = now
                .toLocaleTimeString('id-ID', { hour12: false })
                .replace(/:/g, '.') + ' WIB';
        }

        sinkronkanJadwalDenganWaktu();
    }

    updateWaktu();
    setInterval(updateWaktu, 1000);

    const today = new Date();
    const y = today.getFullYear();
    const m = String(today.getMonth() + 1).padStart(2, '0');
    const d = String(today.getDate()).padStart(2, '0');

    fetch(`https://api.myquran.com/v2/sholat/jadwal/1609/${y}/${m}/${d}`)
        .then(r => r.json())
        .then(res => {
            if (res.status && res.data && res.data.jadwal) {
                const j = res.data.jadwal;

                jadwalHariIni = {
                    Subuh: j.subuh.replace(':', '.'),
                    Dzuhur: j.dzuhur.replace(':', '.'),
                    Ashar: j.ashar.replace(':', '.'),
                    Maghrib: j.maghrib.replace(':', '.'),
                    Isya: j.isya.replace(':', '.')
                };

                document.getElementById('sholat-subuh').textContent = jadwalHariIni.Subuh;
                document.getElementById('sholat-dzuhur').textContent = jadwalHariIni.Dzuhur;
                document.getElementById('sholat-ashar').textContent = jadwalHariIni.Ashar;
                document.getElementById('sholat-maghrib').textContent = jadwalHariIni.Maghrib;
                document.getElementById('sholat-isya').textContent = jadwalHariIni.Isya;

                modeManual = false;
                sinkronkanJadwalDenganWaktu();
            }
        })
        .catch(() => {
            sinkronkanJadwalDenganWaktu();
        });
</script>
@endPushOnce
