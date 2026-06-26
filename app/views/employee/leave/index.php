<div class="container-fluid p-0 fade-in">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i data-lucide="clipboard-list" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Riwayat Pengajuan Izin Saya</span>
            <a href="<?= BASEURL ?>/employee/leave_create" class="btn btn-sm btn-primary fw-semibold py-2 px-3 no-print" style="border-radius: 10px;">
                <i data-lucide="plus-circle" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Ajukan Izin Baru
            </a>
        </div>
        
        <div class="card-body-custom">
            <div class="table-responsive">
                <table class="table table-custom table-hover w-100" id="leaveTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tipe Izin</th>
                            <th>Tanggal Cuti</th>
                            <th>Alasan</th>
                            <th>Lampiran</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($requests as $req): 
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-medium"><?= date('d-m-Y', strtotime($req['created_at'])) ?></td>
                                <td><span class="fw-semibold text-secondary"><?= $req['leave_type'] ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                        <?= date('d-m-Y', strtotime($req['start_date'])) ?>
                                    </div>
                                    <small class="text-muted">s/d</small>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                        <?= date('d-m-Y', strtotime($req['end_date'])) ?>
                                    </div>
                                    <?php 
                                        $diff = (strtotime($req['end_date']) - strtotime($req['start_date'])) / 86400 + 1;
                                    ?>
                                    <span class="badge bg-light text-dark border mt-1" style="font-size: 0.72rem;"><?= $diff ?> Hari</span>
                                </td>
                                <td><?= htmlspecialchars($req['reason']) ?></td>
                                <td>
                                    <?php if (!empty($req['attachment'])): ?>
                                        <a href="<?= BASEURL ?>/uploads/attachments/<?= $req['attachment'] ?>" target="_blank" class="btn btn-xs btn-outline-primary px-2 py-1" style="font-size: 0.78rem; border-radius: 6px;">
                                            <i data-lucide="file-down" class="d-inline-block align-middle me-1" style="width: 14px; height: 14px;"></i> Lihat File
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= strtolower($req['status']) ?> px-2.5 py-1" style="font-size: 0.78rem;"><?= $req['status'] ?></span>
                                </td>
                                <td>
                                    <small class="text-secondary"><?= !empty($req['admin_note']) ? htmlspecialchars($req['admin_note']) : '-' ?></small>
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
    $('#leaveTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ izin",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 izin",
            "zeroRecords": "Anda belum pernah mengajukan izin.",
            "paginate": {
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        },
        "drawCallback": function() {
            lucide.createIcons();
        }
    });
});
</script>
