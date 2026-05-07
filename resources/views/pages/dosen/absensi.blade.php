@extends('layouts.admin')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="text-dark fw-bold mb-0">{{ $title }}</h1>
        <p class="text-secondary small mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ $backUrl }}" class="btn btn-light border btn-sm">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
</div>

@if ($hariLibur)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
    <i class="bx bx-calendar-x fs-5"></i>
    <div><strong>Hari Libur:</strong> {{ $hariLibur->keterangan }} — Absensi tidak dapat dilakukan hari ini.</div>
</div>
@endif

<div class="row g-3">

    {{-- ── KIRI: QR Dinamis ─────────────────────────────────────────────── --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm" style="position: sticky; top: 80px;">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-secondary mb-0 small">QR Presensi — {{ $mataKuliah->nama_mata_kuliah }}</p>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <p class="fw-bold h5 mb-0" id="scanClock">00:00:00</p>
                            <span id="modeBadge" class="badge rounded-pill px-2 py-1" style="font-size:.72rem"></span>
                        </div>
                    </div>
                    <div class="text-end">
                        <p class="text-muted small mb-0">Berlaku</p>
                        <p class="fw-bold text-primary mb-0" id="countdownDisplay">30:00</p>
                    </div>
                </div>

                @if ($hariLibur)
                <div class="text-center py-4 text-muted">
                    <i class="bx bx-calendar-x fs-1 mb-2 d-block"></i>
                    QR tidak tersedia pada hari libur
                </div>
                @else
                {{-- Progress bar countdown --}}
                <div class="progress mb-3" style="height:4px;border-radius:2px">
                    <div class="progress-bar bg-primary" id="countdownBar" style="width:100%;transition:width 1s linear"></div>
                </div>

                {{-- QR Code --}}
                <div class="d-flex justify-content-center mb-3">
                    <div id="qrCodeContainer" style="width:220px;height:220px;display:flex;align-items:center;justify-content:center;">
                        <div class="spinner-border text-primary"></div>
                    </div>
                </div>

                <p class="text-center text-muted small mb-0">
                    <i class="bx bx-mobile-alt me-1"></i>
                    Mahasiswa scan QR ini dengan HP masing-masing
                </p>
                @endif

                {{-- Ringkasan --}}
                <div class="row g-2 mt-3 text-center" id="summaryRow">
                    <div class="col-3">
                        <div class="bg-success bg-opacity-10 rounded-2 py-2">
                            <div class="fw-bold text-success" id="sumHadir">0</div>
                            <div class="text-muted" style="font-size:.7rem">Hadir</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-primary bg-opacity-10 rounded-2 py-2">
                            <div class="fw-bold text-primary" id="sumIzin">0</div>
                            <div class="text-muted" style="font-size:.7rem">Izin</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-warning bg-opacity-10 rounded-2 py-2">
                            <div class="fw-bold text-warning" id="sumSakit">0</div>
                            <div class="text-muted" style="font-size:.7rem">Sakit</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-danger bg-opacity-10 rounded-2 py-2">
                            <div class="fw-bold text-danger" id="sumAlfa">0</div>
                            <div class="text-muted" style="font-size:.7rem">Alfa</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── KANAN: Daftar Mahasiswa ──────────────────────────────────────── --}}
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Daftar Mahasiswa</h6>
                    <span class="badge bg-secondary" id="belumAbsenBadge">— belum absen</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px">No</th>
                                <th>Nama / NIM</th>
                                <th class="text-center" style="width:90px">Masuk</th>
                                <th class="text-center" style="width:90px">Pulang</th>
                                <th class="text-center" style="width:100px">Status</th>
                                <th style="width:60px"></th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <span class="spinner-border spinner-border-sm me-2"></span>Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Modal Edit Status ────────────────────────────────────────────── --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold">Edit Status Kehadiran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3" id="editModalNama"></p>
                <input type="hidden" id="editMahasiswaId">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success edit-status-btn" data-status="Hadir">
                        <i class="bx bx-check-circle me-1"></i> Hadir
                    </button>
                    <button class="btn btn-outline-primary edit-status-btn" data-status="Izin">
                        <i class="bx bx-notepad me-1"></i> Izin
                    </button>
                    <button class="btn btn-outline-warning edit-status-btn" data-status="Sakit">
                        <i class="bx bx-plus-medical me-1"></i> Sakit
                    </button>
                    <button class="btn btn-outline-danger edit-status-btn" data-status="Alfa">
                        <i class="bx bx-x-circle me-1"></i> Alfa
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dataUrl = "{{ $dataUrl }}";
        const qrTokenUrl = "{{ $qrTokenUrl }}";
        const storeManualUrl = "{{ $storeManualUrl }}";
        const csrfToken = "{{ csrf_token() }}";
        const hariLibur = "{{ $hariLibur ? 'true' : 'false' }}" === 'true';

        // ── Clock & Mode Badge ───────────────────────────────────────────
        const jamPulang = "{{ $pengaturan?->jam_pulang ?? '' }}";

        function updateClock() {
            const now = new Date();
            document.getElementById('scanClock').textContent =
                now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });

            const badge = document.getElementById('modeBadge');
            if (!hariLibur && jamPulang) {
                const [h, m, s] = jamPulang.split(':').map(Number);
                const pulangMs = (h * 3600 + m * 60 + (s || 0)) * 1000;
                const nowMs = (now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds()) * 1000;

                if (nowMs >= pulangMs) {
                    badge.textContent = 'Mode Pulang';
                    badge.style.cssText = 'font-size:.72rem;background:#fee2e2;color:#dc2626';
                } else {
                    badge.textContent = 'Mode Masuk';
                    badge.style.cssText = 'font-size:.72rem;background:#dcfce7;color:#16a34a';
                }
            }
        }
        updateClock();
        setInterval(updateClock, 1000);

        // ── QR Code ─────────────────────────────────────────────────────
        if (!hariLibur) {
            let qrInstance = null;
            let countdown = 1800;
            let countdownId = null;

            function formatCountdown(seconds) {
                const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                const s = String(seconds % 60).padStart(2, '0');
                return m + ':' + s;
            }

            async function fetchAndRenderQr() {
                try {
                    const res = await fetch(qrTokenUrl);
                    const data = await res.json();

                    const container = document.getElementById('qrCodeContainer');
                    container.innerHTML = '';

                    qrInstance = new QRCode(container, {
                        text: data.token,
                        width: 220,
                        height: 220,
                        colorDark: '#1a1f36',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.M,
                    });

                    countdown = data.expires_in;
                    startCountdown();
                } catch (e) {
                    console.error('Gagal memuat QR', e);
                }
            }

            function startCountdown() {
                if (countdownId) {
                    clearInterval(countdownId);
                }

                const bar = document.getElementById('countdownBar');

                countdownId = setInterval(function() {
                    countdown--;
                    document.getElementById('countdownDisplay').textContent = formatCountdown(countdown);
                    bar.style.width = (countdown / 1800 * 100) + '%';
                    bar.className = 'progress-bar ' + (countdown <= 60 ? 'bg-danger' : 'progress-bar bg-primary');

                    if (countdown <= 0) {
                        clearInterval(countdownId);
                        fetchAndRenderQr();
                    }
                }, 1000);
            }

            fetchAndRenderQr();
        }

        // ── Tabel mahasiswa ─────────────────────────────────────────────
        const statusConfig = {
            'Hadir': {
                bg: 'bg-success',
                text: 'text-success',
                label: 'Hadir'
            },
            'Izin': {
                bg: 'bg-primary',
                text: 'text-primary',
                label: 'Izin'
            },
            'Sakit': {
                bg: 'bg-warning',
                text: 'text-warning',
                label: 'Sakit'
            },
            'Alfa': {
                bg: 'bg-danger',
                text: 'text-danger',
                label: 'Alfa'
            },
        };

        function statusBadge(status) {
            if (!status) {
                return '<span class="badge bg-light text-secondary border">Belum</span>';
            }
            const cfg = statusConfig[status] || {};
            return `<span class="badge ${cfg.bg} bg-opacity-10 ${cfg.text} border">${cfg.label}</span>`;
        }

        function renderTable(data) {
            const tbody = document.getElementById('siswaTableBody');
            let hadir = 0,
                izin = 0,
                sakit = 0,
                alfa = 0,
                belum = 0;

            tbody.innerHTML = data.map((s, i) => {
                if (s.status === 'Hadir') {
                    hadir++;
                } else if (s.status === 'Izin') {
                    izin++;
                } else if (s.status === 'Sakit') {
                    sakit++;
                } else if (s.status === 'Alfa') {
                    alfa++;
                } else {
                    belum++;
                }

                const rowClass = !s.status ? 'table-light' : '';
                return `<tr class="${rowClass}" id="row-${s.id}">
                        <td class="text-muted">${i + 1}</td>
                        <td>
                            <div class="fw-semibold">${s.nama}</div>
                            <div class="text-muted small">${s.nim}</div>
                        </td>
                        <td class="text-center"><span class="fw-semibold text-primary">${s.jam_masuk || '—'}</span></td>
                        <td class="text-center"><span class="fw-semibold text-danger">${s.jam_pulang || '—'}</span></td>
                        <td class="text-center">${statusBadge(s.status)}</td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm border btn-edit"
                                data-id="${s.id}" data-nama="${s.nama}"
                                ${hariLibur ? 'disabled' : ''}>
                                <i class="bx bx-edit-alt"></i>
                            </button>
                        </td>
                    </tr>`;
            }).join('');

            document.getElementById('sumHadir').textContent = hadir;
            document.getElementById('sumIzin').textContent = izin;
            document.getElementById('sumSakit').textContent = sakit;
            document.getElementById('sumAlfa').textContent = alfa;
            document.getElementById('belumAbsenBadge').textContent = `${belum} belum absen`;

            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('editMahasiswaId').value = this.dataset.id;
                    document.getElementById('editModalNama').textContent = this.dataset.nama;
                    new bootstrap.Modal(document.getElementById('editModal')).show();
                });
            });
        }

        async function loadData() {
            const res = await fetch(dataUrl);
            const data = await res.json();
            renderTable(data);
        }

        loadData();
        setInterval(loadData, 10000);

        // ── Edit status (modal) ─────────────────────────────────────────
        document.querySelectorAll('.edit-status-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const siswaId = document.getElementById('editMahasiswaId').value;
                const status = this.dataset.status;
                const labels = {
                    Hadir: '<i class="bx bx-check-circle me-1"></i> Hadir',
                    Izin: '<i class="bx bx-notepad me-1"></i> Izin',
                    Sakit: '<i class="bx bx-plus-medical me-1"></i> Sakit',
                    Alfa: '<i class="bx bx-x-circle me-1"></i> Alfa',
                };

                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                try {
                    await fetch(storeManualUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            mahasiswa_id: siswaId,
                            status
                        }),
                    });
                    bootstrap.Modal.getInstance(document.getElementById('editModal'))?.hide();
                    await loadData();
                } finally {
                    this.disabled = false;
                    this.innerHTML = labels[status] || status;
                }
            });
        });
    });
</script>
@endpush