<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="<?= BASEURL ?>/employee/leave" class="btn btn-sm btn-light border fw-semibold text-secondary">
            <i class="bi bi-arrow-left-short fs-5 align-middle"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i class="bi bi-send-plus-fill me-2 text-primary"></i>Form Pengajuan Izin Baru</span>
        </div>
        
        <div class="card-body-custom">
            <form action="<?= BASEURL ?>/employee/leave_create" method="POST" enctype="multipart/form-data" onsubmit="return validateDates();">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="leave_type" class="form-label fw-semibold">Jenis Izin <span class="text-danger">*</span></label>
                        <select name="leave_type" id="leave_type" class="form-select" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Izin">Izin (Keperluan Pribadi)</option>
                            <option value="Sakit">Sakit (Memerlukan Surat Dokter)</option>
                            <option value="Cuti">Cuti Tahunan</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="end_date" class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="end_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="reason" class="form-label fw-semibold">Alasan Pengajuan <span class="text-danger">*</span></label>
                    <textarea name="reason" id="reason" rows="4" class="form-control" placeholder="Tuliskan alasan detail pengajuan Anda..." required></textarea>
                </div>

                <div class="mb-4">
                    <label for="attachment" class="form-label fw-semibold">Dokumen Lampiran (Opsional)</label>
                    <input type="file" name="attachment" id="attachment" class="form-control" accept="image/jpeg, image/png, application/pdf">
                    <small class="text-muted">Format yang didukung: JPG, PNG, PDF. Maks: 2MB. (Contoh: Surat Sakit Dokter, Undangan, dll.)</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= BASEURL ?>/employee/leave" class="btn btn-light border px-4 py-2 text-secondary fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateDates() {
    var start = new Date(document.getElementById('start_date').value);
    var end = new Date(document.getElementById('end_date').value);
    
    if (start > end) {
        Swal.fire({
            icon: 'warning',
            title: 'Tanggal Tidak Valid',
            text: 'Tanggal mulai tidak boleh melebihi tanggal selesai.',
            confirmButtonColor: '#4361ee'
        });
        return false;
    }
    return true;
}
</script>
