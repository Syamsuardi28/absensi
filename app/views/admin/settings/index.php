<div class="container-fluid p-0">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan Jam Kerja & Instansi</span>
        </div>
        
        <div class="card-body-custom">
            <form action="<?= BASEURL ?>/admin/settings" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary">Ketentuan Absensi</h5>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="working_hour_start" class="form-label fw-semibold">Batas Jam Masuk Kerja <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-clock"></i></span>
                            <input type="time" name="working_hour_start" id="working_hour_start" class="form-control" value="<?= htmlspecialchars($settings['working_hour_start'] ?? '08:00') ?>" required>
                        </div>
                        <small class="text-muted">Karyawan yang melakukan absen masuk melebihi jam ini akan otomatis ditandai statusnya sebagai <strong>Terlambat</strong>.</small>
                    </div>
                </div>

                <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary mt-4">Profil Instansi / Perusahaan</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="company_name" class="form-label fw-semibold">Nama Instansi <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" id="company_name" class="form-control" value="<?= htmlspecialchars($settings['company_name'] ?? 'PT. Solusi Teknologi Nusantara') ?>" placeholder="Masukkan nama instansi..." required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="company_phone" class="form-label fw-semibold">Nomor Telepon Instansi</label>
                        <input type="text" name="company_phone" id="company_phone" class="form-control" value="<?= htmlspecialchars($settings['company_phone'] ?? '') ?>" placeholder="Contoh: 021-...">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="company_address" class="form-label fw-semibold">Alamat Instansi</label>
                    <textarea name="company_address" id="company_address" rows="3" class="form-control" placeholder="Masukkan alamat lengkap instansi..."><?= htmlspecialchars($settings['company_address'] ?? '') ?></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</div>
