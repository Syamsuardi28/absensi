<div class="container-fluid p-0 fade-in">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i data-lucide="clipboard-check" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Persetujuan Izin & Cuti Karyawan</span>
            
            <!-- Quick filters (Status) -->
            <div class="no-print">
                <form action="<?= BASEURL ?>/admin/leave" method="GET" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm" style="border-radius: 8px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Pending" <?= ($filters['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= ($filters['status'] === 'Approved') ? 'selected' : '' ?>>Disetujui</option>
                        <option value="Rejected" <?= ($filters['status'] === 'Rejected') ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </form>
            </div>
        </div>
        
        <div class="card-body-custom">
            <div class="table-responsive">
                <table class="table table-custom table-hover w-100" id="adminLeaveTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Karyawan</th>
                            <th>Tipe Izin</th>
                            <th>Tanggal Cuti</th>
                            <th>Alasan</th>
                            <th>Lampiran</th>
                            <th>Status</th>
                            <th style="width: 15%;" class="text-center no-print">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($requests as $req): 
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($req['name']) ?></div>
                                    <small class="text-secondary font-monospace">NIP: <?= $req['nip'] ?></small>
                                </td>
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
                                        <a href="<?= BASEURL ?>/uploads/attachments/<?= $req['attachment'] ?>" target="_blank" class="btn btn-xs btn-outline-info px-2 py-1" style="font-size: 0.78rem; border-radius: 6px;">
                                            <i data-lucide="file-text" class="d-inline-block align-middle me-1" style="width: 14px; height: 14px;"></i> Lihat File
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= strtolower($req['status']) ?> px-2.5 py-1" style="font-size: 0.78rem;"><?= $req['status'] ?></span>
                                </td>
                                <td class="text-center no-print">
                                    <?php if ($req['status'] === 'Pending'): ?>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button onclick="openActionModal(<?= $req['id'] ?>, 'Approved', '<?= htmlspecialchars($req['name'], ENT_QUOTES) ?>')" class="btn btn-sm btn-success px-2 py-1 fw-semibold" style="border-radius: 8px; font-size: 0.8rem;">
                                                <i data-lucide="check" class="d-inline-block align-middle me-1" style="width: 14px; height: 14px;"></i> Setujui
                                            </button>
                                            <button onclick="openActionModal(<?= $req['id'] ?>, 'Rejected', '<?= htmlspecialchars($req['name'], ENT_QUOTES) ?>')" class="btn btn-sm btn-danger px-2 py-1 fw-semibold" style="border-radius: 8px; font-size: 0.8rem;">
                                                <i data-lucide="x" class="d-inline-block align-middle me-1" style="width: 14px; height: 14px;"></i> Tolak
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <small class="text-muted italic">Sudah Diproses</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Approval Action Modal -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 24px; box-shadow: 0 15px 50px rgba(0,0,0,0.1);">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold" id="actionModalLabel">Tindakan Persetujuan Izin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL ?>/admin/leave_action" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="id" id="action_id">
                <input type="hidden" name="status" id="action_status">
                
                <div class="modal-body py-4 px-4">
                    <div class="mb-3">
                        <label for="admin_note" class="form-label fw-semibold">Catatan Admin (Opsional)</label>
                        <textarea name="admin_note" id="admin_note" rows="3" class="form-control" style="border-radius: 12px;" placeholder="Masukkan catatan penolakan/persetujuan untuk karyawan..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border px-3 py-2 fw-semibold" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="actionSubmitBtn" class="btn px-4 py-2 fw-semibold" style="border-radius: 10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#adminLeaveTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ pengajuan",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 pengajuan",
            "zeroRecords": "Tidak ada pengajuan izin ditemukan.",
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

function openActionModal(id, status, name) {
    document.getElementById('action_id').value = id;
    document.getElementById('action_status').value = status;
    document.getElementById('actionModalLabel').textContent = (status === 'Approved' ? 'Setujui' : 'Tolak') + ' Izin Karyawan: ' + name;
    
    var btn = document.getElementById('actionSubmitBtn');
    if (status === 'Approved') {
        btn.className = 'btn btn-success px-4 py-2 fw-semibold';
        btn.textContent = 'Ya, Setujui';
    } else {
        btn.className = 'btn btn-danger px-4 py-2 fw-semibold';
        btn.textContent = 'Ya, Tolak';
    }
    
    var actionModal = new bootstrap.Modal(document.getElementById('actionModal'));
    actionModal.show();
}
</script>
