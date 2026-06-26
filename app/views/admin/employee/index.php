<div class="container-fluid p-0 fade-in">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i data-lucide="users" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Daftar Karyawan</span>
            
            <a href="<?= BASEURL ?>/admin/employee_add" class="btn btn-sm btn-primary py-2 px-3 fw-semibold no-print" style="border-radius: 10px;">
                <i data-lucide="user-plus" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Tambah Karyawan
            </a>
        </div>
        
        <div class="card-body-custom">
            <div class="table-responsive">
                <table class="table table-custom table-hover w-100" id="employeeTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Foto</th>
                            <th>NIP</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th>Status</th>
                            <th style="width: 15%;" class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($employees as $emp): 
                            $photoPath = BASEURL . '/assets/img/default-avatar.svg';
                            if (!empty($emp['photo'])) {
                                $photoPath = BASEURL . '/uploads/profile/' . $emp['photo'];
                            }
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="<?= $photoPath ?>" alt="Foto" class="rounded-circle" width="40" height="40" style="object-fit: cover; border: 1.5px solid #ffffff; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                                </td>
                                <td><span class="fw-semibold text-secondary font-monospace"><?= $emp['nip'] ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($emp['name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($emp['email']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($emp['position_name'] ? $emp['position_name'] : '-') ?></td>
                                <td><?= htmlspecialchars($emp['department_name'] ? $emp['department_name'] : '-') ?></td>
                                <td>
                                    <?php if ($emp['status_aktif'] == 1): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center no-print">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= BASEURL ?>/admin/employee_detail/<?= $emp['id'] ?>" class="btn btn-sm btn-light text-info" title="Detail"><i data-lucide="eye" style="width: 16px; height: 16px;"></i></a>
                                        <a href="<?= BASEURL ?>/admin/employee_edit/<?= $emp['id'] ?>" class="btn btn-sm btn-light text-warning" title="Ubah"><i data-lucide="edit-3" style="width: 16px; height: 16px;"></i></a>
                                        <button onclick="confirmDelete(<?= $emp['id'] ?>, '<?= htmlspecialchars($emp['name'], ENT_QUOTES) ?>')" class="btn btn-sm btn-light text-danger" title="Hapus"><i data-lucide="trash-2" style="width: 16px; height: 16px;"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#employeeTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ karyawan",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 karyawan",
            "infoFiltered": "(difilter dari _MAX_ total karyawan)",
            "zeroRecords": "Tidak ada data karyawan ditemukan",
            "paginate": {
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        },
        "drawCallback": function() {
            // Render newly generated Lucide icons after DataTables redraw
            lucide.createIcons();
        }
    });
});

function confirmDelete(id, name) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus data karyawan "' + name + '"? Semua riwayat absensi dan izin juga akan terhapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASEURL ?>/admin/employee_delete/' + id;
        }
    });
}
</script>
