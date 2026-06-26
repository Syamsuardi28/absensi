<div class="container-fluid p-0 fade-in">
    <div class="card card-custom">
        <div class="card-header-custom">
            <span class="fw-bold text-dark"><i data-lucide="fingerprint" class="d-inline-block me-2 align-middle text-primary" style="width: 20px; height: 20px;"></i>Pencatatan Absensi Karyawan</span>
        </div>
        
        <div class="card-body-custom text-center py-5">
            <!-- Digital Clock Section -->
            <div class="digital-clock mb-2" id="live-clock" style="font-size: 3.8rem; letter-spacing: 0.05em; font-weight: 700; color: var(--primary-color);">00:00:00</div>
            <div class="text-secondary small fw-semibold uppercase tracking-wider mb-5">
                <i data-lucide="clock" class="d-inline-block me-1 align-middle" style="width: 14px; height: 14px;"></i> 
                Batas Jam Masuk Kerja: <?= htmlspecialchars($working_hour_start) ?> WIB
            </div>

            <!-- Webcam Section -->
            <?php if (!$today_attendance || empty($today_attendance['check_out'])): ?>
                <?php if (!$today_attendance || !in_array($today_attendance['status'], ['Izin', 'Sakit', 'Cuti'])): ?>
                <div id="camera-section" class="mb-4 d-flex flex-column align-items-center">
                    <div class="video-container position-relative bg-dark overflow-hidden mb-3" style="width: 100%; max-width: 400px; aspect-ratio: 4/3; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                        <video id="webcam" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                        <canvas id="canvas" class="d-none"></canvas>
                        <div id="camera-status" class="position-absolute top-50 start-50 translate-middle text-white text-center w-100 px-3">
                            <i data-lucide="camera" class="mb-2" style="width: 32px; height: 32px; opacity: 0.7;"></i>
                            <p class="mb-0 small">Meminta Akses Kamera...</p>
                        </div>
                    </div>
                    <button type="button" id="btn-start-camera" class="btn btn-outline-secondary btn-sm rounded-pill px-4" style="font-size: 0.8rem;">
                        <i data-lucide="refresh-cw" class="d-inline-block me-1 align-middle" style="width: 14px; height: 14px;"></i> Muat Ulang Kamera
                    </button>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Main Button Action Section -->
            <div class="d-flex justify-content-center mb-4">
                <?php if (!$today_attendance): ?>
                    <!-- NOT CHECKED IN -->
                    <div class="w-100" style="max-width: 400px;">
                        <div class="alert alert-warning border-0 py-3 mb-4 text-start" style="border-radius: 12px; background-color: rgba(245, 158, 11, 0.08); color: #b45309; font-size: 0.9rem;">
                            <i data-lucide="info" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Pastikan wajah terlihat jelas di kamera sebelum menekan tombol Absen Masuk.
                        </div>
                        <form id="checkin-form" action="<?= BASEURL ?>/employee/checkin" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="latitude" id="lat-in">
                            <input type="hidden" name="longitude" id="lon-in">
                            <input type="hidden" name="photo" id="photo-in">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-pill hover-scale" style="background: linear-gradient(135deg, #6C5CE7 0%, #5A4FCF 100%); border: none; box-shadow: 0 10px 20px rgba(108, 92, 231, 0.35);">
                                <i data-lucide="camera" class="d-inline-block me-2 align-middle" style="width: 20px; height: 20px;"></i> ABSEN MASUK
                            </button>
                        </form>
                    </div>
                <?php elseif (empty($today_attendance['check_out'])): ?>
                    <!-- CHECKED IN BUT NOT CHECKED OUT -->
                    <?php if (in_array($today_attendance['status'], ['Izin', 'Sakit', 'Cuti'])): ?>
                        <div class="w-100" style="max-width: 500px;">
                            <div class="badge bg-info-subtle text-info fs-6 px-4 py-2 rounded-pill mb-3">Status: <?= $today_attendance['status'] ?></div>
                            <p class="text-secondary">Hari ini Anda tercatat dalam status izin kerja resmi.</p>
                        </div>
                    <?php else: ?>
                        <div class="w-100" style="max-width: 400px;">
                            <div class="alert alert-success border-0 py-3 mb-4 text-start" style="border-radius: 12px; background-color: rgba(16, 185, 129, 0.08); color: #047857; font-size: 0.9rem;">
                                <i data-lucide="check" class="d-inline-block me-1 align-middle" style="width: 16px; height: 16px;"></i> Presensi masuk telah tercatat pada: <strong><?= date('H:i:s', strtotime($today_attendance['check_in'])) ?></strong>
                            </div>
                            <form id="checkout-form" action="<?= BASEURL ?>/employee/checkout" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="hidden" name="latitude" id="lat-out">
                                <input type="hidden" name="longitude" id="lon-out">
                                <input type="hidden" name="photo" id="photo-out">
                                <button type="submit" class="btn btn-danger btn-lg w-100 py-3 fw-bold rounded-pill hover-scale" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 10px 20px rgba(239, 68, 68, 0.35);">
                                    <i data-lucide="camera" class="d-inline-block me-2 align-middle" style="width: 20px; height: 20px;"></i> ABSEN PULANG
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- COMPLETED -->
                    <div class="w-100" style="max-width: 500px;">
                        <div class="badge bg-success text-white fs-6 px-4 py-2.5 rounded-pill mb-3" style="border: none !important;">
                            <i data-lucide="check-circle-2" class="d-inline-block me-1 align-middle" style="width: 18px; height: 18px;"></i> Kehadiran Hari Ini Selesai
                        </div>
                        <p class="text-secondary small">Seluruh proses pencatatan presensi masuk dan pulang Anda telah lengkap beserta rekam wajah.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Attendance Info Details -->
            <?php if ($today_attendance): ?>
                <div class="row justify-content-center mt-5">
                    <div class="col-md-10 col-lg-8">
                        <div class="card bg-light border-0 p-4" style="border-radius: 20px;">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-4 text-start"><i data-lucide="info" class="d-inline-block me-1 align-middle text-primary" style="width: 16px; height: 16px;"></i> Detail Kehadiran Hari Ini</h6>
                            
                            <div class="row align-items-center">
                                <!-- Col Data -->
                                <div class="col-md-7 border-end-md pe-md-4">
                                    <div class="row mb-3 text-start">
                                        <div class="col-6 text-secondary font-weight-500">Status Kehadiran:</div>
                                        <div class="col-6 fw-bold text-dark"><?= $today_attendance['status'] ?></div>
                                    </div>
                                    
                                    <div class="row mb-3 text-start">
                                        <div class="col-6 text-secondary font-weight-500">Jam Absen Masuk:</div>
                                        <div class="col-6 fw-bold text-success font-monospace"><?= date('H:i:s', strtotime($today_attendance['check_in'])) ?></div>
                                    </div>
                                    
                                    <?php if ($today_attendance['latitude_in'] && $today_attendance['longitude_in']): ?>
                                        <div class="row mb-3 text-start" style="font-size: 0.85rem;">
                                            <div class="col-6 text-secondary font-weight-500">Titik GPS Masuk:</div>
                                            <div class="col-6 text-muted font-monospace"><?= $today_attendance['latitude_in'] ?>, <?= $today_attendance['longitude_in'] ?></div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="row mb-3 text-start">
                                        <div class="col-6 text-secondary font-weight-500">Jam Absen Pulang:</div>
                                        <div class="col-6 fw-bold text-danger font-monospace"><?= $today_attendance['check_out'] ? date('H:i:s', strtotime($today_attendance['check_out'])) : '-' ?></div>
                                    </div>

                                    <?php if ($today_attendance['latitude_out'] && $today_attendance['longitude_out']): ?>
                                        <div class="row mb-0 text-start" style="font-size: 0.85rem;">
                                            <div class="col-6 text-secondary font-weight-500">Titik GPS Pulang:</div>
                                            <div class="col-6 text-muted font-monospace"><?= $today_attendance['latitude_out'] ?>, <?= $today_attendance['longitude_out'] ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Col Photos -->
                                <div class="col-md-5 mt-4 mt-md-0 ps-md-4">
                                    <div class="d-flex justify-content-center gap-3">
                                        <?php if (!empty($today_attendance['photo_in'])): ?>
                                        <div class="text-center">
                                            <img src="<?= BASEURL ?>/uploads/attendance/<?= $today_attendance['photo_in'] ?>" alt="Foto Masuk" class="rounded-3 shadow-sm mb-2" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #10b981;">
                                            <div class="small fw-semibold text-success">Foto Masuk</div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($today_attendance['photo_out'])): ?>
                                        <div class="text-center">
                                            <img src="<?= BASEURL ?>/uploads/attendance/<?= $today_attendance['photo_out'] ?>" alt="Foto Pulang" class="rounded-3 shadow-sm mb-2" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #ef4444;">
                                            <div class="small fw-semibold text-danger">Foto Pulang</div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const cameraStatus = document.getElementById('camera-status');
    const btnStartCamera = document.getElementById('btn-start-camera');
    
    // Hidden inputs
    const photoIn = document.getElementById('photo-in');
    const photoOut = document.getElementById('photo-out');
    
    const checkinForm = document.getElementById('checkin-form');
    const checkoutForm = document.getElementById('checkout-form');
    
    // Live Clock logic
    function updateClock() {
        const now = new Date();
        const clock = document.getElementById('live-clock');
        if (clock) {
            clock.textContent = now.toLocaleTimeString('id-ID');
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    async function startCamera() {
        if (!video) return; // if element doesn't exist (already checked in/out completely)
        
        try {
            cameraStatus.classList.remove('d-none');
            cameraStatus.innerHTML = '<i data-lucide="loader-2" class="mb-2 animate-spin" style="width: 32px; height: 32px; opacity: 0.7;"></i><p class="mb-0 small">Memulai kamera...</p>';
            lucide.createIcons();
            
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
            video.srcObject = stream;
            cameraStatus.classList.add('d-none');
        } catch (err) {
            console.error("Error accessing camera: ", err);
            cameraStatus.innerHTML = '<i data-lucide="camera-off" class="mb-2 text-danger" style="width: 32px; height: 32px;"></i><p class="mb-0 small text-danger fw-semibold">Kamera tidak diizinkan atau tidak ditemukan.</p>';
            cameraStatus.classList.remove('d-none');
            lucide.createIcons();
        }
    }
    
    function captureImage() {
        if (!video || !video.srcObject) return null;
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        return canvas.toDataURL('image/jpeg', 0.8);
    }
    
    if (video) {
        startCamera();
        btnStartCamera?.addEventListener('click', startCamera);
    }
    
    // Intercept checkin
    if (checkinForm) {
        checkinForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const imgData = captureImage();
            if (!imgData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Kamera',
                    text: 'Kamera belum siap atau tidak diizinkan. Mohon izinkan akses kamera untuk melanjutkan presensi.'
                });
                return;
            }
            photoIn.value = imgData;
            
            // Get location if needed (omitted here for simplicity, assuming existing logic)
            this.submit();
        });
    }
    
    // Intercept checkout
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const imgData = captureImage();
            if (!imgData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Kamera',
                    text: 'Kamera belum siap atau tidak diizinkan. Mohon izinkan akses kamera untuk melanjutkan presensi.'
                });
                return;
            }
            photoOut.value = imgData;
            this.submit();
        });
    }
});
</script>
