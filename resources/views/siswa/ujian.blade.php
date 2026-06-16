<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujian - PPDB Online</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-slate-50 font-sans antialiased h-dvh flex flex-col">
    <nav class="bg-white border-b border-slate-200 shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-14 items-center">
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-semibold text-slate-900">PPDB Online</h2>
                    <span class="text-sm text-slate-400">|</span>
                    <span class="text-sm text-slate-500">Ujian</span>
                </div>
                <div class="flex items-center gap-6">
                    <div id="timer" class="text-sm font-semibold text-red-600"></div>
                    <span class="text-sm text-slate-600">{{ auth()->user()->nama_siswa }}</span>
                    <form action="{{ route('siswa.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex-1 flex overflow-hidden">
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <div id="soalContainer" class="max-w-3xl mx-auto">
                <div id="soalContent">
                    <div class="flex items-start gap-3 mb-6">
                        <span id="soalNomor" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold shrink-0"></span>
                        <div class="flex-1 space-y-3">
                            <p id="soalPertanyaan" class="text-slate-900 font-medium text-base leading-relaxed"></p>
                            <div id="soalGambarContainer" class="hidden">
                                <img id="soalGambar" src="" alt="Gambar soal"
                                     class="max-h-64 w-auto rounded-lg border border-slate-200 shadow-sm">
                            </div>
                        </div>
                    </div>
                    <div id="soalOpsi" class="ml-11 space-y-3"></div>
                </div>

                <div class="ml-11 mt-8 flex items-center justify-between">
                    <button id="prevBtn" type="button"
                            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        &larr; Sebelumnya
                    </button>
                    <span id="progressText" class="text-sm text-slate-500"></span>
                    <button id="nextBtn" type="button"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Selanjutnya &rarr;
                    </button>
                </div>

                <div class="ml-11 mt-6 flex justify-center">
                    <form id="examForm" action="{{ route('siswa.ujian.selesai') }}" method="POST">
                        @csrf
                        <button type="submit" id="selesaiBtn"
                                class="rounded-lg bg-red-600 px-8 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition"
                                onclick="return confirm('Yakin ingin mengakhiri ujian? Jawaban yang belum tersimpan akan hilang.')">
                            Selesai & Submit
                        </button>
                    </form>
                </div>
            </div>
        </main>

        <aside class="w-64 bg-white border-l border-slate-200 overflow-y-auto shrink-0 hidden lg:block p-4">
            <div class="text-sm font-semibold text-slate-700 mb-3">Navigasi Soal</div>
            <div id="soalGrid" class="grid grid-cols-5 gap-2"></div>
            <div class="mt-4 pt-4 border-t border-slate-200 text-xs text-slate-400 space-y-1">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-blue-500"></span> Sedang dikerjakan</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-green-500"></span> Sudah dijawab</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-slate-200"></span> Belum dijawab</div>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const navigasiUrl = '{{ route('siswa.ujian.navigasi') }}';
            const jawabUrl = '{{ route('siswa.ujian.jawab') }}';
            const selesaiUrl = '{{ route('siswa.ujian.selesai') }}';
            const mulai = {{ $ujian->waktu_mulai->timestamp }} * 1000;
            const durasi = {{ $ujian->durasi }} * 60 * 1000;
            const akhir = mulai + durasi;
            const timerEl = document.getElementById('timer');
            const form = document.getElementById('examForm');

            let sudahSelesai = false;
            let soalAktif = {{ $ujian->soal_aktif }};
            let totalSoal = {{ count($soalList) }};

            const soalData = @json($soalList);

            const jawabanData = @json($jawaban);

            const elNomor = document.getElementById('soalNomor');
            const elPertanyaan = document.getElementById('soalPertanyaan');
            const elGambarContainer = document.getElementById('soalGambarContainer');
            const elGambar = document.getElementById('soalGambar');
            const elOpsi = document.getElementById('soalOpsi');
            const elGrid = document.getElementById('soalGrid');
            const elProgress = document.getElementById('progressText');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');

            function pad(n) { return String(n).padStart(2, '0'); }

            function updateTimer() {
                const now = Date.now();
                const sisa = Math.max(0, akhir - now);
                const totalDetik = Math.floor(sisa / 1000);
                const jam = Math.floor(totalDetik / 3600);
                const menit = Math.floor((totalDetik % 3600) / 60);
                const detik = totalDetik % 60;
                timerEl.textContent = 'Sisa waktu: ' + (jam > 0 ? jam + ':' : '') + pad(menit) + ':' + pad(detik);
                if (totalDetik <= 0 && !sudahSelesai) {
                    sudahSelesai = true;
                    timerEl.textContent = 'Waktu habis!';
                    timerEl.classList.add('text-red-700');
                    fetch(selesaiUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } })
                        .then(function () { window.location.href = '{{ route('siswa.dashboard') }}'; })
                        .catch(function () { form.submit(); });
                }
            }

            setInterval(updateTimer, 1000);
            updateTimer();

            function renderSoal(index) {
                const s = soalData[index];
                if (!s) return;
                elNomor.textContent = index + 1;
                elPertanyaan.textContent = s.pertanyaan;
                if (s.gambar) {
                    elGambar.src = s.gambar;
                    elGambarContainer.classList.remove('hidden');
                } else {
                    elGambarContainer.classList.add('hidden');
                }
                const jawab = jawabanData[s.id] || null;
                const labels = [
                    { key: 'a', label: 'A.', teks: s.opsi_a },
                    { key: 'b', label: 'B.', teks: s.opsi_b },
                    { key: 'c', label: 'C.', teks: s.opsi_c },
                    { key: 'd', label: 'D.', teks: s.opsi_d },
                ];
                elOpsi.innerHTML = labels.map(function (o) {
                    var checked = jawab === o.key ? 'checked' : '';
                    return '<label class="flex items-center gap-3 p-3 rounded-lg border transition cursor-pointer ' +
                        (checked ? 'border-blue-400 bg-blue-50' : 'border-slate-200 hover:border-slate-300') + '">' +
                        '<input type="radio" name="jawaban" value="' + o.key + '" data-soal="' + s.id + '" ' + checked +
                        ' class="jawaban-radio w-4 h-4 text-blue-600 shrink-0">' +
                        '<span class="text-sm text-slate-700"><span class="font-semibold uppercase mr-2">' + o.label + '</span>' + o.teks + '</span>' +
                        '</label>';
                }).join('');

                document.querySelectorAll('.jawaban-radio').forEach(function (radio) {
                    radio.addEventListener('change', function () {
                        var soalId = this.getAttribute('data-soal');
                        var jawaban = this.value;
                        this.closest('#soalOpsi').querySelectorAll('label').forEach(function (l) {
                            l.classList.remove('border-blue-400', 'bg-blue-50');
                        });
                        this.closest('label').classList.add('border-blue-400', 'bg-blue-50');
                        jawabanData[soalId] = jawaban;
                        fetch(jawabUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                            body: JSON.stringify({ id_soal: soalId, jawaban_dipilih: jawaban }),
                        });
                        renderGrid();
                    });
                });

                prevBtn.disabled = index === 0;
                nextBtn.disabled = index === totalSoal - 1;
                elProgress.textContent = 'Soal ' + (index + 1) + ' dari ' + totalSoal;
                renderGrid();
            }

            function renderGrid() {
                var html = '';
                for (var i = 0; i < totalSoal; i++) {
                    var s = soalData[i];
                    var terjawab = !!jawabanData[s.id];
                    var aktif = i === soalAktif;
                    var cls = aktif ? 'bg-blue-500 text-white' : (terjawab ? 'bg-green-500 text-white' : 'bg-slate-200 text-slate-600');
                    html += '<button type="button" data-index="' + i + '" class="soal-nav w-8 h-8 rounded text-xs font-semibold ' + cls + ' hover:opacity-80 transition">' + (i + 1) + '</button>';
                }
                elGrid.innerHTML = html;
                document.querySelectorAll('.soal-nav').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var idx = parseInt(this.getAttribute('data-index'));
                        navigasiKe(idx);
                    });
                });
            }

            function navigasiKe(index) {
                if (index < 0 || index >= totalSoal || index === soalAktif) return;
                soalAktif = index;
                renderSoal(index);
                fetch(navigasiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: JSON.stringify({ arah: 'ke', nomor: index }),
                });
            }

            prevBtn.addEventListener('click', function () {
                if (soalAktif > 0) navigasiKe(soalAktif - 1);
            });

            nextBtn.addEventListener('click', function () {
                if (soalAktif < totalSoal - 1) navigasiKe(soalAktif + 1);
            });

            renderSoal(soalAktif);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft' && soalAktif > 0) navigasiKe(soalAktif - 1);
                if (e.key === 'ArrowRight' && soalAktif < totalSoal - 1) navigasiKe(soalAktif + 1);
            });
        })();
    </script>
</body>
</html>
