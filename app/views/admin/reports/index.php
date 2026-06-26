<div class="container-fluid p-0 fade-in">
    <div class="row">
        <!-- Daily Report Form -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100 mb-0">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i data-lucide="calendar" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Laporan Harian</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= BASEURL ?>/attendance/report" method="GET" target="_blank">
                        <input type="hidden" name="type" value="daily">
                        
                        <div class="mb-3">
                            <label for="date" class="form-label fw-semibold text-secondary">Pilih Tanggal</label>
                            <input type="date" name="date" id="date" class="form-control" style="border-radius: 10px;" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="dept_daily" class="form-label fw-semibold text-secondary">Pilih Departemen</label>
                            <select name="department_id" id="dept_daily" class="form-select" style="border-radius: 10px;">
                                <option value="">Semua Departemen</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="print" class="btn btn-outline-primary w-50 fw-semibold" style="border-radius: 10px;">
                                <i data-lucide="printer" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Cetak PDF
                            </button>
                            <button type="submit" name="action" value="export" class="btn btn-success w-50 fw-semibold text-white" style="border-radius: 10px; border: none; background: #10b981;">
                                <i data-lucide="file-spreadsheet" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Ekspor CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Monthly Report Form -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100 mb-0">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i data-lucide="calendar-days" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Laporan Bulanan</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= BASEURL ?>/attendance/report" method="GET" target="_blank">
                        <input type="hidden" name="type" value="monthly">
                        
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="month" class="form-label fw-semibold text-secondary">Pilih Bulan</label>
                                <select name="month" id="month" class="form-select" style="border-radius: 10px;" required>
                                    <?php 
                                    $months = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                    $currentMonth = (int)date('m');
                                    foreach ($months as $num => $name):
                                    ?>
                                        <option value="<?= $num ?>" <?= ($currentMonth == $num) ? 'selected' : '' ?>><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="year_monthly" class="form-label fw-semibold text-secondary">Tahun</label>
                                <select name="year" id="year_monthly" class="form-select" style="border-radius: 10px;" required>
                                    <?php 
                                    $currentYear = date('Y');
                                    foreach ($years as $yr): 
                                    ?>
                                        <option value="<?= $yr ?>" <?= ($currentYear == $yr) ? 'selected' : '' ?>><?= $yr ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="dept_monthly" class="form-label fw-semibold text-secondary">Pilih Departemen</label>
                            <select name="department_id" id="dept_monthly" class="form-select" style="border-radius: 10px;">
                                <option value="">Semua Departemen</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="print" class="btn btn-outline-primary w-50 fw-semibold" style="border-radius: 10px;">
                                <i data-lucide="printer" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Cetak PDF
                            </button>
                            <button type="submit" name="action" value="export" class="btn btn-success w-50 fw-semibold text-white" style="border-radius: 10px; border: none; background: #10b981;">
                                <i data-lucide="file-spreadsheet" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Ekspor CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Yearly Report Form -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100 mb-0">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i data-lucide="calendar-check" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Laporan Tahunan</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= BASEURL ?>/attendance/report" method="GET" target="_blank">
                        <input type="hidden" name="type" value="yearly">
                        
                        <div class="mb-3">
                            <label for="year_yearly" class="form-label fw-semibold text-secondary">Pilih Tahun</label>
                            <select name="year" id="year_yearly" class="form-select" style="border-radius: 10px;" required>
                                <?php 
                                $currentYear = date('Y');
                                foreach ($years as $yr): 
                                    ?>
                                    <option value="<?= $yr ?>" <?= ($currentYear == $yr) ? 'selected' : '' ?>><?= $yr ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="dept_yearly" class="form-label fw-semibold text-secondary">Pilih Departemen</label>
                            <select name="department_id" id="dept_yearly" class="form-select" style="border-radius: 10px;">
                                <option value="">Semua Departemen</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="print" class="btn btn-outline-primary w-50 fw-semibold" style="border-radius: 10px;">
                                <i data-lucide="printer" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Cetak PDF
                            </button>
                            <button type="submit" name="action" value="export" class="btn btn-success w-50 fw-semibold text-white" style="border-radius: 10px; border: none; background: #10b981;">
                                <i data-lucide="file-spreadsheet" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Ekspor CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
