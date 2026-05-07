@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h1 class="text-dark fw-bold mb-0">Scan QR Presensi</h1>
            <p class="text-secondary small mb-0">{{ $mahasiswa->mataKuliah->nama_mata_kuliah }}</p>
        </div>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-light border btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Dashboard
        </a>
    </div>

    @if ($hariLibur)
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="bx bx-calendar-x fs-5"></i>
            <div><strong>Hari Libur:</strong> {{ $hariLibur->keterangan }} — Presensi tidak dapat dilakukan hari ini.</div>
        </div>
    @elseif ($absensiHariIni && is_null($absensiHariIni->jam_pulang))
        <div class="alert alert-info d-flex align-items-center gap-2 mb-3">
            <i class="bx bx-check-circle fs-5"></i>
            <div>
                Anda sudah absen <strong>masuk</strong> hari ini pukul
                <strong>{{ substr($absensiHariIni->jam_masuk, 0, 5) }}</strong>.
                Scan lagi nanti untuk absen <strong>pulang</strong>.
            </div>
        </div>
    @elseif ($absensiHariIni && !is_null($absensiHariIni->jam_pulang))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="bx bx-check-double fs-5"></i>
            <div>Kehadiran hari ini sudah lengkap (masuk &amp; pulang). Sampai jumpa besok!</div>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <p class="text-secondary small text-center mb-3">
                        Arahkan kamera ke QR yang ditampilkan dosen di depan kelas
                    </p>

                    @if (!$hariLibur && !($absensiHariIni && !is_null($absensiHariIni->jam_pulang)))
                        <div id="qrScanner" style="width:100%;border-radius:8px;overflow:hidden;"></div>
                        <div id="cameraError" class="alert alert-light border text-center small mt-3 d-none">
                            <i class="bx bx-camera-off me-1"></i>
                            Kamera tidak tersedia. Pastikan izin kamera telah diberikan.
                        </div>

                        {{-- Result box --}}
                        <div id="scanResult" class="mt-3 d-none">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 border" id="scanResultInner">
                                <span id="scanResultIcon" class="fs-3"></span>
                                <div>
                                    <p class="fw-semibold mb-0" id="scanResultTitle"></p>
                                    <p class="small mb-0 text-muted" id="scanResultDesc"></p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bx bx-camera-off fs-1 mb-2 d-block"></i>
                            Kamera tidak aktif
                        </div>
                    @endif

                </div>
            </div>

            {{-- Info kehadiran hari ini --}}
            @if ($absensiHariIni)
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">Status Kehadiran Hari Ini</h6>
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="bg-success bg-opacity-10 rounded-2 py-2 px-1">
                                    <div class="fw-bold text-success">{{ substr($absensiHariIni->jam_masuk, 0, 5) }}</div>
                                    <div class="text-muted" style="font-size:.7rem">Jam Masuk</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-danger bg-opacity-10 rounded-2 py-2 px-1">
                                    <div class="fw-bold text-danger">{{ $absensiHariIni->jam_pulang ? substr($absensiHariIni->jam_pulang, 0, 5) : '—' }}</div>
                                    <div class="text-muted" style="font-size:.7rem">Jam Pulang</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-primary bg-opacity-10 rounded-2 py-2 px-1">
                                    <div class="fw-bold text-primary">{{ $absensiHariIni->keterangan ?? '—' }}</div>
                                    <div class="text-muted" style="font-size:.7rem">Keterangan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@push('addon-script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const hariLibur       = {{ $hariLibur ? 'true' : 'false' }};
        const sudahLengkap    = {{ ($absensiHariIni && !is_null($absensiHariIni->jam_pulang)) ? 'true' : 'false' }};
        const scanUrl         = "{{ route('mahasiswa.absensi.scan') }}";
        const csrfToken       = "{{ csrf_token() }}";

        const resultMessages = {
            'tepat waktu': { icon: '✅', title: 'Hadir — Tepat Waktu',  desc: 'Kehadiran Anda berhasil dicatat.',         cls: 'border-success bg-success bg-opacity-10' },
            'terlambat':   { icon: '⚠️', title: 'Hadir — Terlambat',    desc: 'Anda terlambat, tapi tetap dicatat.',       cls: 'border-warning bg-warning bg-opacity-10' },
            'pulang':      { icon: '🏠', title: 'Absen Pulang Dicatat', desc: 'Sampai jumpa besok!',                       cls: 'border-info bg-info bg-opacity-10'       },
        };

        function showResult(message) {
            const cfg  = resultMessages[message];
            const icon = cfg ? cfg.icon  : '❌';
            const title = cfg ? cfg.title : 'Gagal';
            const desc  = cfg ? cfg.desc  : message;
            const cls   = cfg ? cfg.cls   : 'border-danger bg-danger bg-opacity-10';

            document.getElementById('scanResultIcon').textContent  = icon;
            document.getElementById('scanResultTitle').textContent = title;
            document.getElementById('scanResultDesc').textContent  = desc;
            document.getElementById('scanResultInner').className   = `d-flex align-items-center gap-3 p-3 rounded-3 border ${cls}`;
            document.getElementById('scanResult').classList.remove('d-none');

            if (cfg) {
                setTimeout(() => window.location.reload(), 2500);
            }
        }

        document.addEventListener('DOMContentLoaded', async function () {
            if (hariLibur || sudahLengkap) { return; }

            let isProcessing = false;

            async function handleScan(token) {
                if (isProcessing) { return; }
                isProcessing = true;

                try {
                    const res  = await fetch(scanUrl, {
                        method:  'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body:    JSON.stringify({ token }),
                    });
                    const data = await res.json();

                    if (data.status === 'success') {
                        showResult(data.message);
                    } else {
                        showResult(data.message);
                        setTimeout(() => { isProcessing = false; }, 3000);
                    }
                } catch (e) {
                    showResult('Gagal mengirim data, coba lagi');
                    setTimeout(() => { isProcessing = false; }, 3000);
                }
            }

            try {
                const cameras = await Html5Qrcode.getCameras();
                if (!cameras.length) { throw new Error('No camera'); }

                const qr    = new Html5Qrcode('qrScanner');
                const width = document.getElementById('qrScanner').offsetWidth;
                await qr.start(
                    cameras[0].id,
                    { fps: 10, qrbox: { width: Math.min(width - 16, 240), height: Math.min(width - 16, 240) } },
                    (decodedText) => handleScan(decodedText),
                    () => {}
                );
            } catch (e) {
                document.getElementById('cameraError').classList.remove('d-none');
            }
        });
    </script>
@endpush
