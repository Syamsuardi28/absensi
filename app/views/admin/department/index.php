<div class="container-fluid p-0 fade-in">
    <div class="row">
        <!-- List Departemen -->
        <div class="col-lg-8 mb-4">
            <div class="card card-custom h-100 mb-0">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i data-lucide="building-2" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Daftar Departemen</span>
                </div>
                <div class="card-body-custom p-0 table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>Nama Departemen</th>
                                <th style="width: 25%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($departments)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">Belum ada data departemen.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($departments as $dept): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($dept['department_name']) ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button onclick="openEditModal(<?= $dept['id'] ?>, '<?= htmlspecialchars($dept['department_name'], ENT_QUOTES) ?>')" class="btn btn-sm btn-light text-warning" title="Ubah"><i data-lucide="edit-3" style="width: 16px; height: 16px;"></i></button>
                                                <button onclick="confirmDelete(<?= $dept['id'] ?>, '<?= htmlspecialchars($dept['department_name'], ENT_QUOTES) ?>')" class="btn btn-sm btn-light text-danger" title="Hapus"><i data-lucide="trash-2" style="width: 16px; height: 16px;"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tambah Departemen -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <span class="fw-bold text-dark"><i data-lucide="plus-circle" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Tambah Departemen</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= BASEURL ?>/admin/department_add" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="mb-3">
                            <label for="department_name" class="form-label fw-semibold text-secondary">Nama Departemen <span class="text-danger">*</span></label>
                            <input type="text" name="department_name" id="department_name" class="form-control" style="border-radius: 10px;" placeholder="Contoh: IT, HRD, Marketing..." required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-semibold py-2" style="border-radius: 10px;">Tambah Departemen</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold" id="editModalLabel">Ubah Nama Departemen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-body py-4 px-4">
                    <div class="mb-3">
                        <label for="edit_department_name" class="form-label fw-semibold text-secondary">Nama Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="department_name" id="edit_department_name" class="form-control" style="border-radius: 10px;" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border px-3 py-2 fw-semibold" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold" style="border-radius: 10px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(id, name) {
    document.getElementById('editForm').action = '<?= BASEURL ?>/admin/department_edit/' + id;
    document.getElementById('edit_department_name').value = name;
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}

function confirmDelete(id, name) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus departemen "' + name + '"?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASEURL ?>/admin/department_delete/' + id;
        }
    });
}
</script>
