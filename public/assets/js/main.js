document.addEventListener('DOMContentLoaded', function() {
    // 1. Sidebar Toggle Logic
    const menuToggle = document.getElementById('menu-toggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('wrapper').classList.toggle('toggled');
        });
    }

    // Global Search Interceptor
    const globalSearch = document.getElementById('global-search');
    if (globalSearch) {
        globalSearch.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            let handledByDt = false;
            
            // Check if jQuery and DataTables exist
            if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
                const tables = jQuery.fn.dataTable.tables();
                if (tables.length > 0) {
                    // Use official API to search all active DataTables
                    jQuery.fn.dataTable.tables({ api: true }).search(val).draw();
                    handledByDt = true;
                }
            }

            // Fallback for standard/custom tables without DataTables (e.g. Attendance History)
            if (!handledByDt) {
                const tableRows = document.querySelectorAll('.table-custom tbody tr');
                if (tableRows.length > 0) {
                    tableRows.forEach(row => {
                        // Ignore the "No data" row
                        if (row.querySelector('td') && row.querySelector('td').getAttribute('colspan')) {
                            row.style.display = val === '' ? '' : 'none';
                            return;
                        }
                        
                        // Show/hide based on content match
                        const text = row.textContent.toLowerCase();
                        if (text.includes(val)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                }
            }
        });

        // Global Redirect on Enter
        globalSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const val = this.value.trim();
                if (val !== '') {
                    // Check if there is any table on the current page
                    const hasDt = typeof jQuery !== 'undefined' && jQuery.fn.DataTable && jQuery.fn.dataTable.tables().length > 0;
                    const hasStandard = document.querySelectorAll('.table-custom').length > 0;
                    
                    if (!hasDt && !hasStandard) {
                        if (window.USER_ROLE === 'admin') {
                            window.location.href = window.BASE_URL + '/admin/attendance?search=' + encodeURIComponent(val);
                        } else {
                            Swal.fire({
                                icon: 'info',
                                title: 'Fitur Pencarian',
                                text: 'Fitur pencarian ini aktif pada halaman yang memiliki tabel data (misal: Riwayat Absensi).'
                            });
                        }
                    }
                }
            }
        });
    }

    // 2. Real-time Digital Clock
    const clockElement = document.getElementById('live-clock');
    const dateElement = document.getElementById('live-date');
    if (clockElement) {
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;

            if (dateElement) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateElement.textContent = now.toLocaleDateString('id-ID', options);
            }
        }
        updateClock();
        setInterval(updateClock, 1000);
    }

    // 3. Image Upload Preview
    const photoInput = document.getElementById('photo-input');
    const photoPreview = document.getElementById('photo-preview');
    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // 4. GPS Geolocation Form Interceptors
    const checkinForm = document.getElementById('checkin-form');
    if (checkinForm) {
        checkinForm.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Mendeteksi Lokasi GPS...',
                text: 'Harap izinkan akses lokasi di browser Anda untuk keperluan verifikasi.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        document.getElementById('lat-in').value = position.coords.latitude;
                        document.getElementById('lon-in').value = position.coords.longitude;
                        Swal.close();
                        checkinForm.submit();
                    },
                    (error) => {
                        Swal.close();
                        Swal.fire({
                            icon: 'warning',
                            title: 'GPS Tidak Terdeteksi',
                            text: 'Gagal mendeteksi lokasi. Presensi Anda akan dikirim tanpa titik koordinat GPS.',
                            confirmButtonColor: '#6C5CE7'
                        }).then(() => {
                            checkinForm.submit();
                        });
                    },
                    { enableHighAccuracy: true, timeout: 5000 }
                );
            } else {
                Swal.close();
                checkinForm.submit();
            }
        });
    }

    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Mendeteksi Lokasi GPS...',
                text: 'Harap izinkan akses lokasi di browser Anda.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        document.getElementById('lat-out').value = position.coords.latitude;
                        document.getElementById('lon-out').value = position.coords.longitude;
                        Swal.close();
                        checkoutForm.submit();
                    },
                    (error) => {
                        Swal.close();
                        Swal.fire({
                            icon: 'warning',
                            title: 'GPS Tidak Terdeteksi',
                            text: 'Gagal mendeteksi lokasi. Presensi akan dikirim tanpa koordinat GPS.',
                            confirmButtonColor: '#6C5CE7'
                        }).then(() => {
                            checkoutForm.submit();
                        });
                    },
                    { enableHighAccuracy: true, timeout: 5000 }
                );
            } else {
                Swal.close();
                checkoutForm.submit();
            }
        });
    }

    // 5. Dynamic SaaS Calendar Renderer
    const calendarGrid = document.getElementById('calendar-grid');
    if (calendarGrid) {
        const today = new Date();
        const year = today.getFullYear();
        const month = today.getMonth(); // 0-indexed

        // First day of current month
        const firstDayIndex = new Date(year, month, 1).getDay();
        // Total days in current month
        const totalDays = new Date(year, month + 1, 0).getDate();

        // Get weekday names starting Sunday
        const weekdayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        
        // Render headers
        weekdayNames.forEach(day => {
            const el = document.createElement('div');
            el.className = 'calendar-day-label';
            el.textContent = day;
            calendarGrid.appendChild(el);
        });

        // Blank cells before first day
        // Sunday is index 0
        for (let i = 0; i < firstDayIndex; i++) {
            const el = document.createElement('div');
            el.className = 'calendar-day-cell other-month';
            calendarGrid.appendChild(el);
        }

        // Render days
        const logs = window.attendanceLogs || {};

        for (let day = 1; day <= totalDays; day++) {
            const el = document.createElement('div');
            el.className = 'calendar-day-cell';
            el.textContent = day;

            // Generate YYYY-MM-DD string
            const dayStr = String(day).padStart(2, '0');
            const monthStr = String(month + 1).padStart(2, '0');
            const dateKey = `${year}-${monthStr}-${dayStr}`;

            if (logs[dateKey]) {
                const status = logs[dateKey].toLowerCase();
                if (status === 'hadir') {
                    el.classList.add('hadir');
                    el.title = 'Hadir Tepat Waktu';
                } else if (status === 'terlambat') {
                    el.classList.add('terlambat');
                    el.title = 'Hadir Terlambat';
                } else if (status === 'alpa' || status === 'mangkir') {
                    el.classList.add('mangkir');
                    el.title = 'Mangkir / Alpha';
                } else if (['izin', 'sakit', 'cuti'].includes(status)) {
                    el.classList.add('izin');
                    el.title = logs[dateKey]; // Show status name
                }
            }

            calendarGrid.appendChild(el);
        }
    }
});
