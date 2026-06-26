<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="<?= BASEURL ?>/admin/employee" class="btn btn-sm btn-light border fw-semibold text-secondary">
            <i class="bi bi-arrow-left-short fs-5 align-middle"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Form Tambah Karyawan Baru</span>
        </div>
        
        <div class="card-body-custom">
            <form action="<?= BASEURL ?>/admin/employee_add" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <!-- Photo Column -->
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="profile-preview-wrapper">
                            <img src="<?= BASEURL ?>/assets/img/default-avatar.svg" id="photo-preview" class="profile-preview" alt="Preview Foto">
                            <label for="photo-input" class="photo-upload-btn">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input type="file" name="photo" id="photo-input" class="d-none" accept="image/jpeg, image/png">
                        </div>
                        <small class="text-muted d-block mt-2">Format: JPG, PNG. Maks: 2MB.</small>
                    </div>

                    <!-- Details Column -->
                    <div class="col-md-9">
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary">Informasi Akun</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Masukkan nama lengkap..." required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="nama@perusahaan.com" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Kata Sandi Default <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                <small class="text-muted">Karyawan dapat merubah kata sandi ini nanti.</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label fw-semibold">Nomor Induk Pegawai (NIP) <span class="text-danger">*</span></label>
                                <input type="text" name="nip" id="nip" class="form-control" placeholder="Contoh: 2026001" required>
                            </div>
                        </div>

                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary mt-3">Detail Karyawan & Pekerjaan</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="position_id" class="form-label fw-semibold">Jabatan</label>
                                <select name="position_id" id="position_id" class="form-select">
                                    <option value="">-- Pilih Jabatan --</option>
                                    <?php foreach ($positions as $pos): ?>
                                        <option value="<?= $pos['id'] ?>"><?= htmlspecialchars($pos['position_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="department_id" class="form-label fw-semibold">Departemen</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">-- Pilih Departemen --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="text" name="phone" id="phone" class="form-control" placeholder="Contoh: 0812...">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="status_aktif" class="form-label fw-semibold">Status Karyawan</label>
                                <select name="status_aktif" id="status_aktif" class="form-select">
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">Alamat Rumah</label>
                            <textarea name="address" id="address" rows="3" class="form-control" placeholder="Masukkan alamat lengkap karyawan..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= BASEURL ?>/admin/employee" class="btn btn-light border px-4 py-2 text-secondary fw-semibold">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Simpan Data</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
