<!-- Embed Calendar Logs JSON -->
<script>
    window.attendanceLogs = <?= json_encode($calendar_logs) ?>;
</script>

<div class="container-fluid p-0 fade-in">
    <!-- Welcome Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Selamat Datang, Admin 👋</h1>
            <p class="text-secondary mb-0">Kelola kehadiran dan cuti karyawan dengan mudah hari ini.</p>
        </div>
        <div class="text-muted small fw-semibold bg-white px-3 py-2 rounded-3 shadow-sm border border-light">
            <i data-lucide="calendar" class="d-inline-block me-1 align-middle text-primary" style="width: 16px; height: 16px;"></i>
            <span class="align-middle"><?= date('l, d F Y') ?></span>
        </div>
    </div>

    <!-- 5 Horizontal Statistic Cards -->
    <div class="row mb-4">
        <!-- Total Karyawan (Biru) -->
        <div class="col col-md-4 col-lg mb-3">
            <div class="stat-card-saas hover-scale">
                <div class="stat-icon-saas text-primary" style="background-color: rgba(108, 92, 231, 0.12);">
                    <i data-lucide="users"></i>
                </div>
                <div class="stat-info-saas">
                    <h3><?= $total_employees ?></h3>
                    <p>Karyawan</p>
                </div>
            </div>
        </div>

        <!-- Hadir Today (Hijau) -->
        <div class="col col-md-4 col-lg mb-3">
            <div class="stat-card-saas hover-scale">
                <div class="stat-icon-saas text-success" style="background-color: rgba(16, 185, 129, 0.12);">
                    <i data-lucide="user-check"></i>
                </div>
                <div class="stat-info-saas">
                    <h3><?= $stats['hadir'] ?></h3>
                    <p>Hadir</p>
                </div>
            </div>
        </div>

        <!-- Terlambat Today (Kuning) -->
        <div class="col col-md-4 col-lg mb-3">
            <div class="stat-card-saas hover-scale">
                <div class="stat-icon-saas text-warning" style="background-color: rgba(245, 158, 11, 0.12);">
                    <i data-lucide="user-x"></i>
                </div>
                <div class="stat-info-saas">
                    <h3><?= $stats['terlambat'] ?></h3>
                    <p>Terlambat</p>
                </div>
            </div>
        </div>

        <!-- Izin/Sakit Today (Ungu) -->
        <div class="col col-md-6 col-lg mb-3">
            <div class="stat-card-saas hover-scale">
                <div class="stat-icon-saas text-info" style="background-color: rgba(6, 182, 212, 0.12);">
                    <i data-lucide="clipboard-list"></i>
                </div>
                <div class="stat-info-saas">
                    <h3><?= $stats['izin'] + $stats['sakit'] + $stats['cuti'] ?></h3>
                    <p>Izin/Cuti</p>
                </div>
            </div>
        </div>

        <!-- Tidak Hadir Today (Merah) -->
        <div class="col col-md-6 col-lg mb-3">
            <div class="stat-card-saas hover-scale">
                <div class="stat-icon-saas text-danger" style="background-color: rgba(239, 68, 68, 0.12);">
                    <i data-lucide="user-minus"></i>
                </div>
                <div class="stat-info-saas">
                    <h3><?= $stats['alpha'] ?></h3>
                    <p>Mangkir</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout (60% / 40%) -->
    <div class="row">
        <!-- LEFT COLUMN (60%) -->
        <div class="col-xl-7 col-lg-6">
            <!-- SECTION 1: Kalender Absensi -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="calendar-days" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Kalender Presensi Bulanan</span>
                    <span class="badge bg-primary-subtle text-primary border-0 fw-semibold"><?= date('F Y') ?></span>
                </div>
                <div class="card-body-custom">
                    <div class="custom-calendar">
                        <div class="calendar-grid" id="calendar-grid">
                            <!-- Rendered dynamically by main.js -->
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-3 pt-3 border-top" style="font-size: 0.8rem;">
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #10b981;"></span> Hadir</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #f59e0b;"></span> Terlambat</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #3b82f6;"></span> Izin/Cuti</div>
                        <div class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #ef4444;"></span> Tidak Hadir</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Grafik Kehadiran Bar Chart -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="bar-chart-3" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Grafik Rincian Presensi</span>
                </div>
                <div class="card-body-custom">
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="barKehadiranChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Top Employee -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="award" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Karyawan Terbaik Bulan Ini</span>
                </div>
                <div class="card-body-custom">
                    <?php if (empty($top_employees)): ?>
                        <div class="text-center py-4 text-muted">Belum ada rincian data keaktifan karyawan.</div>
                    <?php else: ?>
                        <?php 
                        $ranks = [
                            0 => ['med' => '🥇', 'cls' => 'rank-1', 'title' => 'Terbaik'],
                            1 => ['med' => '🥈', 'cls' => 'rank-2', 'title' => 'Kedua'],
                            2 => ['med' => '🥉', 'cls' => 'rank-3', 'title' => 'Ketiga']
                        ];
                        foreach ($top_employees as $idx => $emp):
                            $photoPath = BASEURL . '/assets/img/default-avatar.svg';
                            if (!empty($emp['photo'])) {
                                $photoPath = BASEURL . '/uploads/profile/' . $emp['photo'];
                            }
                            $rate = $emp['logged_days'] > 0 ? round(($emp['present_days'] / $emp['logged_days']) * 100) : 0;
                        ?>
                            <div class="top-employee-card <?= $ranks[$idx]['cls'] ?> d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="rank-badge"><?= $ranks[$idx]['med'] ?></div>
                                    <img src="<?= $photoPath ?>" alt="Photo" class="rounded-circle me-3" width="50" height="50" style="object-fit: cover; border: 2px solid #ffffff;">
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($emp['name']) ?></h6>
                                        <small class="text-secondary"><?= htmlspecialchars($emp['position_name'] ? $emp['position_name'] : '-') ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-dark fs-5"><?= $rate ?>%</div>
                                    <small class="text-muted">Tingkat Kehadiran</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (40%) -->
        <div class="col-xl-5 col-lg-6">
            <!-- SECTION 5: Statistik Kehadiran Donut Chart -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="pie-chart" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Statistik Persentase Absensi</span>
                </div>
                <div class="card-body-custom">
                    <div style="position: relative; height: 220px; width: 100%;" class="mb-3">
                        <canvas id="donutKehadiranChart"></canvas>
                    </div>
                    <!-- Legend values inside list -->
                    <div class="row text-center mt-3 pt-3 border-top" style="font-size: 0.85rem;">
                        <div class="col-3">
                            <div class="fw-bold text-success"><?= $donut_data[0] ?></div>
                            <small class="text-muted">Hadir</small>
                        </div>
                        <div class="col-3 border-start">
                            <div class="fw-bold text-info"><?= $donut_data[1] ?></div>
                            <small class="text-muted">Izin/Cuti</small>
                        </div>
                        <div class="col-3 border-start">
                            <div class="fw-bold text-purple" style="color: #8b5cf6;"><?= $donut_data[2] ?></div>
                            <small class="text-muted">Sakit</small>
                        </div>
                        <div class="col-3 border-start">
                            <div class="fw-bold text-danger"><?= $donut_data[3] ?></div>
                            <small class="text-muted">Mangkir</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Aktivitas Terbaru Timeline -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom bg-transparent border-0 pb-0">
                    <span class="fw-bold text-dark"><i data-lucide="activity" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Aktivitas Log Terbaru</span>
                </div>
                <div class="card-body-custom">
                    <?php if (empty($timeline)): ?>
                        <div class="text-center py-4 text-muted">Belum ada log aktivitas masuk/pulang hari ini.</div>
                    <?php else: ?>
                        <div class="timeline-saas">
                            <?php foreach ($timeline as $item): ?>
                                <div class="timeline-item-saas <?= $item['type'] ?>">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="timeline-time"><?= $item['time'] ?></span>
                                    </div>
                                    <div class="timeline-title"><?= $item['title'] ?></div>
                                    <div class="timeline-desc"><?= $item['desc'] ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Render Charts -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Bar Chart Kehadiran
    const barCtx = document.getElementById('barKehadiranChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_days) ?>,
            datasets: [
                {
                    label: 'Hadir Tepat Waktu',
                    data: <?= json_encode($chart_hadir) ?>,
                    backgroundColor: '#10b981',
                    borderRadius: 4
                },
                {
                    label: 'Terlambat',
                    data: <?= json_encode($chart_terlambat) ?>,
                    backgroundColor: '#f59e0b',
                    borderRadius: 4
                },
                {
                    label: 'Izin/Sakit/Cuti',
                    data: <?= json_encode($chart_leave) ?>,
                    backgroundColor: '#6C5CE7',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Inter', size: 11, weight: '500' },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });

    // 2. Donut Chart Kehadiran
    const donutCtx = document.getElementById('donutKehadiranChart').getContext('2d');
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin/Cuti', 'Sakit', 'Mangkir (Alpha)'],
            datasets: [{
                data: <?= json_encode($donut_data) ?>,
                backgroundColor: ['#10b981', '#6c5ce7', '#a78bfa', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        font: { family: 'Inter', size: 11, weight: '500' },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            cutout: '70%'
        }
    });
});
</script>
