<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="<?= BASEURL ?>/admin/employee" class="btn btn-sm btn-light border fw-semibold text-secondary">
            <i class="bi bi-arrow-left-short fs-5 align-middle"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row">
        <!-- Profile Summary Card -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom text-center py-4">
                <div class="card-body-custom">
                    <?php 
                    $photoPath = BASEURL . '/assets/img/default-avatar.svg';
                    if (!empty($employee['photo'])) {
                        $photoPath = BASEURL . '/uploads/profile/' . $employee['photo'];
                    }
                    ?>
                    <img src="<?= $photoPath ?>" alt="Photo Profil" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover; border: 4px solid #f1f5f9; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                    
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($employee['name']) ?></h5>
                    <p class="text-muted small mb-3">NIP: <?= $employee['nip'] ?></p>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill"><?= htmlspecialchars($employee['position_name'] ? $employee['position_name'] : '-') ?></span>
                    </div>

                    <div>
                        <?php if ($employee['status_aktif'] == 1): ?>
                            <span class="badge bg-success text-white px-3 py-1 rounded-pill">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill">Non-Aktif</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Profile & Recent Attendance -->
        <div class="col-lg-8">
            <!-- Details Card -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Detail Profil Karyawan</span>
                </div>
                <div class="card-body-custom">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-secondary">Nama Lengkap:</div>
                        <div class="col-sm-8 text-dark fw-bold"><?= htmlspecialchars($employee['name']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-secondary">Alamat Email:</div>
                        <div class="col-sm-8 text-dark"><?= htmlspecialchars($employee['email']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-secondary">Nomor Telepon:</div>
                        <div class="col-sm-8 text-dark"><?= htmlspecialchars($employee['phone'] ? $employee['phone'] : '-') ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-secondary">Departemen:</div>
                        <div class="col-sm-8 text-dark"><?= htmlspecialchars($employee['department_name'] ? $employee['department_name'] : '-') ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-secondary">Alamat Rumah:</div>
                        <div class="col-sm-8 text-dark"><?= nl2br(htmlspecialchars($employee['address'] ? $employee['address'] : '-')) ?></div>
                    </div>
                    <div class="row mb-0">
                        <div class="col-sm-4 fw-semibold text-secondary">Tanggal Terdaftar:</div>
                        <div class="col-sm-8 text-dark"><?= date('d F Y', strtotime($employee['created_at'])) ?></div>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance Log -->
            <div class="card card-custom">
                <div class="card-header-custom d-flex align-items-center justify-content-between">
                    <span class="fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Kehadiran Terakhir</span>
                    <a href="<?= BASEURL ?>/admin/attendance?search=<?= urlencode($employee['nip']) ?>" class="btn btn-sm btn-outline-primary fw-semibold">Lihat Semua</a>
                </div>
                <div class="card-body-custom p-0 table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_attendances)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat kehadiran.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_attendances as $att): ?>
                                    <tr>
                                        <td><?= date('d-m-Y', strtotime($att['attendance_date'])) ?></td>
                                        <td class="font-monospace"><?= $att['check_in'] ? date('H:i:s', strtotime($att['check_in'])) : '-' ?></td>
                                        <td class="font-monospace"><?= $att['check_out'] ? date('H:i:s', strtotime($att['check_out'])) : '-' ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower(str_replace(' ', '', $att['status'])) ?>"><?= $att['status'] ?></span>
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
