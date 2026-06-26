<div class="container-fluid p-0">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i class="bi bi-person-bounding-box me-2 text-primary"></i>Pengaturan Profil Saya</span>
        </div>
        
        <div class="card-body-custom">
            <form action="<?= BASEURL ?>/employee/profile" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <!-- Photo Column -->
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="profile-preview-wrapper">
                            <?php 
                            $photoPath = BASEURL . '/assets/img/default-avatar.svg';
                            if (!empty($employee['photo'])) {
                                $photoPath = BASEURL . '/uploads/profile/' . $employee['photo'];
                            }
                            ?>
                            <img src="<?= $photoPath ?>" id="photo-preview" class="profile-preview" alt="Preview Foto">
                            <label for="photo-input" class="photo-upload-btn">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input type="file" name="photo" id="photo-input" class="d-none" accept="image/jpeg, image/png">
                        </div>
                        <small class="text-muted d-block mt-2">Ubah foto profil dengan mengklik ikon kamera.</small>
                    </div>

                    <!-- Details Column -->
                    <div class="col-md-9">
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary">Informasi Kepegawaian (Read-Only)</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-semibold">Nomor Induk Pegawai (NIP)</label>
                                <input type="text" class="form-control bg-light" value="<?= $employee['nip'] ?>" readonly>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($employee['name']) ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-semibold">Jabatan</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($employee['position_name'] ? $employee['position_name'] : '-') ?>" readonly>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-semibold">Departemen</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($employee['department_name'] ? $employee['department_name'] : '-') ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Alamat Email</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($employee['email']) ?>" readonly>
                        </div>

                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary mt-4">Informasi Kontak & Keamanan (Dapat Diubah)</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($employee['phone']) ?>" placeholder="Contoh: 0812...">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Ubah Kata Sandi</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                                <small class="text-muted">Masukkan kata sandi baru untuk meningkatkan keamanan akun Anda.</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">Alamat Rumah</label>
                            <textarea name="address" id="address" rows="3" class="form-control" placeholder="Masukkan alamat lengkap rumah Anda..."><?= htmlspecialchars($employee['address']) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= BASEURL ?>/employee/dashboard" class="btn btn-light border px-4 py-2 text-secondary fw-semibold">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
