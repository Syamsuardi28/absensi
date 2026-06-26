<!-- Embed Calendar Logs JSON -->
<script>
    window.attendanceLogs = <?= json_encode($calendar_logs) ?>;
</script>

<div class="container-fluid p-0 fade-in">
    <!-- Welcome Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Selamat Datang, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
            <p class="text-secondary mb-0">Catat kehadiran kerja Anda hari ini tepat waktu.</p>
        </div>
        <div class="text-muted small fw-semibold bg-white px-3 py-2 rounded-3 shadow-sm border border-light" id="live-date">
            -- F -- ----
        </div>
    </div>

    <!-- Main Grid (60% Left / 40% Right) -->
    <div class="row">
        <!-- LEFT COLUMN (60%) -->
        <div class="col-xl-7 col-lg-6">
            <!-- Digital Clock & Check-In Widget -->
            <div class="card card-custom mb-4">
                <div class="card-body-custom text-center py-5">
                    <!-- Real-time Digital Clock -->
                    <div class="digital-clock mb-2" id="live-clock" style="font-size: 3.5rem; letter-spacing: 0.05em; font-weight: 700; color: var(--primary-color);">00:00:00</div>
                    <div class="text-secondary small fw-semibold uppercase tracking-wider mb-4">
                        <i data-lucide="clock" class="d-inline-block me-1 align-middle" style="width: 14px; height: 14px;"></i> 
                        Jam Masuk Kerja: <?= htmlspecialchars($working_hour_start) ?> WIB
                    </div>

                    <!-- Attendance Forms -->
                    <div class="d-flex justify-content-center mt-2">
                        <?php if (!$today_attendance): ?>
                            <!-- NOT CHECKED IN -->
                            <div class="w-100">
                                <p class="text-secondary mb-4">Anda belum mencatat absensi masuk hari ini.</p>
                                <form id="checkin-form" action="<?= BASEURL ?>/employee/checkin" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="latitude" id="lat-in">
                                    <input type="hidden" name="longitude" id="lon-in">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill hover-scale" style="background: linear-gradient(135deg, #6C5CE7 0%, #5A4FCF 100%); border: none; box-shadow: 0 10px 20px rgba(108, 92, 231, 0.35);">
                                        <i data-lucide="log-in" class="d-inline-block me-2 align-middle" style="width: 20px; height: 20px;"></i> ABSEN MASUK
                                    </button>
                                </form>
                            </div>
                        <?php elseif (empty($today_attendance['check_out'])): ?>
                            <!-- CHECKED IN BUT NOT CHECKED OUT -->
                            <?php if (in_array($today_attendance['status'], ['Izin', 'Sakit', 'Cuti'])): ?>
                                <!-- LEAVE TODAY -->
                                <div>
                                    <div class="badge bg-info-subtle text-info fs-6 px-4 py-2 rounded-pill mb-3">Status: <?= $today_attendance['status'] ?></div>
                                    <p class="text-muted">Izin Anda hari ini telah disetujui oleh Administrator.</p>
                                </div>
                            <?php else: ?>
                                <div class="w-100">
                                    <div class="mb-4">
                                        <span class="badge badge-<?= strtolower($today_attendance['status']) ?> fs-6 px-3 py-2 rounded-pill mb-2"><?= $today_attendance['status'] ?></span>
                                        <div class="text-secondary small mt-1">Masuk pada: <strong class="text-dark font-monospace"><?= date('H:i:s', strtotime($today_attendance['check_in'])) ?></strong></div>
                                    </div>
                                    <form id="checkout-form" action="<?= BASEURL ?>/employee/checkout" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <input type="hidden" name="latitude" id="lat-out">
                                        <input type="hidden" name="longitude" id="lon-out">
                                        <button type="submit" class="btn btn-danger btn-lg px-5 py-3 fw-bold rounded-pill hover-scale" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 10px 20px rgba(239, 68, 68, 0.35);">
                                            <i data-lucide="log-out" class="d-inline-block me-2 align-middle" style="width: 20px; height: 20px;"></i> ABSEN PULANG
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- COMPLETED -->
                            <div>
                                <div class="badge bg-success-subtle text-success fs-6 px-4 py-2 rounded-pill mb-3"><i data-lucide="check-circle-2" class="d-inline-block me-1 align-middle" style="width: 18px; height: 18px;"></i> Absensi Selesai</div>
                                <p class="text-muted mb-0">Terima kasih, Anda telah mengisi presensi masuk dan pulang hari ini.</p>
                                <div class="mt-3 p-3 bg-light rounded-3 font-monospace d-inline-block" style="font-size: 0.9rem;">
                                    Masuk: <?= date('H:i', strtotime($today_attendance['check_in'])) ?> | Pulang: <?= date('H:i', strtotime($today_attendance['check_out'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- SECTION 1: Kalender Absensi (Personal) -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="calendar" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Riwayat Kalender Saya</span>
                    <span class="badge bg-primary-subtle text-primary border-0 fw-semibold"><?= date('F Y') ?></span>
                </div>
                <div class="card-body-custom">
                    <div class="custom-calendar">
                        <div class="calendar-grid" id="calendar-grid">
                            <!-- Rendered dynamically by main.js -->
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-3 pt-3 border-top" style="font-size: 0.8rem;">
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #10b981;"></span> Tepat Waktu</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #f59e0b;"></span> Terlambat</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #3b82f6;"></span> Izin/Cuti</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #ef4444;"></span> Alpa</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (40%) -->
        <div class="col-xl-5 col-lg-6">
            <!-- Monthly Summary stats -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="pie-chart" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Statistik Bulan Ini</span>
                </div>
                <div class="card-body-custom py-4">
                    <div class="row text-center">
                        <div class="col-6 mb-3 border-end">
                            <h2 class="fw-bold text-primary mb-1"><?= $total_present ?></h2>
                            <span class="text-muted small uppercase fw-semibold">Kehadiran</span>
                        </div>
                        <div class="col-6 mb-3">
                            <h2 class="fw-bold text-warning mb-1"><?= $monthly_stats['terlambat'] ?></h2>
                            <span class="text-muted small uppercase fw-semibold">Terlambat</span>
                        </div>
                        <div class="col-6 border-end pt-2">
                            <h2 class="fw-bold text-info mb-1"><?= $monthly_stats['izin'] + $monthly_stats['sakit'] + $monthly_stats['cuti'] ?></h2>
                            <span class="text-muted small uppercase fw-semibold">Izin/Cuti</span>
                        </div>
                        <div class="col-6 pt-2">
                            <h2 class="fw-bold text-success mb-1"><?= ($total_present > 0) ? round(($monthly_stats['hadir'] / max(1, $total_present)) * 100) : 0 ?>%</h2>
                            <span class="text-muted small uppercase fw-semibold">Akurasi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent logs -->
            <div class="card card-custom">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="history" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>5 Kehadiran Terakhir</span>
                </div>
                <div class="card-body-custom p-0 table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_logs)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat presensi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_logs as $log): ?>
                                    <tr>
                                        <td class="fw-medium"><?= date('d-m-Y', strtotime($log['attendance_date'])) ?></td>
                                        <td class="font-monospace text-success"><?= $log['check_in'] ? date('H:i', strtotime($log['check_in'])) : '--:--' ?></td>
                                        <td class="font-monospace text-danger"><?= $log['check_out'] ? date('H:i', strtotime($log['check_out'])) : '--:--' ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower(str_replace(' ', '', $log['status'])) ?>"><?= $log['status'] ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
