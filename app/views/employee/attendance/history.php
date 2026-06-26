<div class="container-fluid p-0">
    <div class="card card-custom">
        <div class="card-header-custom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <span class="fw-bold text-dark"><i class="bi bi-calendar3 me-2 text-primary"></i>Riwayat Kehadiran Saya</span>
            
            <!-- Filters -->
            <div class="no-print">
                <form action="<?= BASEURL ?>/employee/history" method="GET" class="row g-2 align-items-center">
                    <div class="col-auto">
                        <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Bulan --</option>
                            <?php 
                            $months = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                            foreach ($months as $num => $name):
                            ?>
                                <option value="<?= $num ?>" <?= ($filters['month'] == $num) ? 'selected' : '' ?>><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Tahun --</option>
                            <?php foreach ($years as $yr): ?>
                                <option value="<?= $yr ?>" <?= ($filters['year'] == $yr) ? 'selected' : '' ?>><?= $yr ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Status --</option>
                            <option value="Hadir" <?= ($filters['status'] === 'Hadir') ? 'selected' : '' ?>>Hadir</option>
                            <option value="Terlambat" <?= ($filters['status'] === 'Terlambat') ? 'selected' : '' ?>>Terlambat</option>
                            <option value="Izin" <?= ($filters['status'] === 'Izin') ? 'selected' : '' ?>>Izin</option>
                            <option value="Sakit" <?= ($filters['status'] === 'Sakit') ? 'selected' : '' ?>>Sakit</option>
                            <option value="Cuti" <?= ($filters['status'] === 'Cuti') ? 'selected' : '' ?>>Cuti</option>
                        </select>
                    </div>
                    <?php if (!empty($filters['month']) || !empty($filters['year']) || !empty($filters['status'])): ?>
                        <div class="col-auto">
                            <a href="<?= BASEURL ?>/employee/history" class="btn btn-sm btn-light text-danger"><i class="bi bi-x-circle"></i> Reset</a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="card-body-custom p-0 table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 10%;">No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th class="text-center">Foto (In/Out)</th>
                        <th>Durasi Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($attendances)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada riwayat kehadiran pada kriteria pencarian ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $no = ($page - 1) * 15 + 1;
                        foreach ($attendances as $att): 
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-semibold"><?= date('d-m-Y', strtotime($att['attendance_date'])) ?></td>
                                <td class="font-monospace text-success"><?= $att['check_in'] ? date('H:i:s', strtotime($att['check_in'])) : '-' ?></td>
                                <td class="font-monospace text-danger"><?= $att['check_out'] ? date('H:i:s', strtotime($att['check_out'])) : '-' ?></td>
                                <td>
                                    <span class="badge badge-<?= strtolower(str_replace(' ', '', $att['status'])) ?> px-2 py-1"><?= $att['status'] ?></span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <?php if (!empty($att['photo_in'])): ?>
                                            <a href="<?= BASEURL ?>/uploads/attendance/<?= $att['photo_in'] ?>" target="_blank" title="Foto Masuk">
                                                <img src="<?= BASEURL ?>/uploads/attendance/<?= $att['photo_in'] ?>" alt="In" class="rounded shadow-sm" style="width: 32px; height: 32px; object-fit: cover; border: 1.5px solid #10b981;">
                                            </a>
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border: 1px dashed #ccc;" title="Tanpa Foto Masuk"><i class="bi bi-person-bounding-box text-muted" style="font-size: 0.7rem;"></i></div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($att['photo_out'])): ?>
                                            <a href="<?= BASEURL ?>/uploads/attendance/<?= $att['photo_out'] ?>" target="_blank" title="Foto Pulang">
                                                <img src="<?= BASEURL ?>/uploads/attendance/<?= $att['photo_out'] ?>" alt="Out" class="rounded shadow-sm" style="width: 32px; height: 32px; object-fit: cover; border: 1.5px solid #ef4444;">
                                            </a>
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border: 1px dashed #ccc;" title="Tanpa Foto Pulang"><i class="bi bi-person-bounding-box text-muted" style="font-size: 0.7rem;"></i></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="font-monospace">
                                    <?php 
                                    if (!empty($att['check_in']) && !empty($att['check_out'])) {
                                        $t1 = strtotime($att['check_in']);
                                        $t2 = strtotime($att['check_out']);
                                        $diff = $t2 - $t1;
                                        $hours = floor($diff / 3600);
                                        $mins = floor(($diff % 3600) / 60);
                                        echo "$hours Jam $mins Menit";
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="card-footer bg-white border-0 py-3 no-print">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm justify-content-end mb-0">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= BASEURL ?>/employee/history?page=<?= $page - 1 ?><?= !empty($filters['month']) ? '&month=' . $filters['month'] : '' ?><?= !empty($filters['year']) ? '&year=' . $filters['year'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="<?= BASEURL ?>/employee/history?page=<?= $i ?><?= !empty($filters['month']) ? '&month=' . $filters['month'] : '' ?><?= !empty($filters['year']) ? '&year=' . $filters['year'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= BASEURL ?>/employee/history?page=<?= $page + 1 ?><?= !empty($filters['month']) ? '&month=' . $filters['month'] : '' ?><?= !empty($filters['year']) ? '&year=' . $filters['year'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>
