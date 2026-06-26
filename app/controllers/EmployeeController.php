<?php
class EmployeeController extends Controller {
    private $employeeModel;
    private $attendanceModel;
    private $leaveModel;
    private $settingModel;
    private $userModel;

    public function __construct() {
        // Enforce Employee Role
        Session::checkEmployee();

        $this->employeeModel = $this->model('EmployeeModel');
        $this->attendanceModel = $this->model('AttendanceModel');
        $this->leaveModel = $this->model('LeaveModel');
        $this->settingModel = $this->model('SettingModel');
        $this->userModel = $this->model('UserModel');
    }

    // 1. Dashboard
    public function dashboard() {
        $data['title'] = 'Dashboard Karyawan';
        $data['active_menu'] = 'dashboard';
        
        $employeeId = Session::get('employee_id');
        $today = date('Y-m-d');

        // Fetch Today's Attendance
        $data['today_attendance'] = $this->attendanceModel->getAttendanceByDate($employeeId, $today);

        // Fetch working hours limit
        $data['working_hour_start'] = $this->settingModel->getValue('working_hour_start', '08:00');

        // Fetch Stats for current month
        $year = date('Y');
        $month = date('m');
        
        // Count Hadir, Terlambat, Izin, Sakit, Cuti for this employee
        $db = new Database();
        $db->query("SELECT status, COUNT(*) as count 
                    FROM attendances 
                    WHERE employee_id = :employee_id 
                    AND YEAR(attendance_date) = :year 
                    AND MONTH(attendance_date) = :month 
                    GROUP BY status");
        $db->bind(':employee_id', $employeeId);
        $db->bind(':year', $year);
        $db->bind(':month', $month);
        $results = $db->resultSet();

        $stats = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'cuti' => 0];
        foreach ($results as $row) {
            $statusLower = strtolower($row['status']);
            if (array_key_exists($statusLower, $stats)) {
                $stats[$statusLower] = (int)$row['count'];
            }
        }
        $data['monthly_stats'] = $stats;
        $data['total_present'] = $stats['hadir'] + $stats['terlambat'];

        // Get personal monthly logs for calendar view
        $db->query("SELECT attendance_date, status FROM attendances 
                    WHERE employee_id = :employee_id 
                    AND YEAR(attendance_date) = :year AND MONTH(attendance_date) = :month");
        $db->bind(':employee_id', $employeeId);
        $db->bind(':year', $year);
        $db->bind(':month', $month);
        $calRows = $db->resultSet();
        $calLogs = [];
        foreach ($calRows as $row) {
            $calLogs[$row['attendance_date']] = $row['status'];
        }
        $data['calendar_logs'] = $calLogs;

        // Latest logs (limit 5)
        $data['recent_logs'] = $this->attendanceModel->getHistoryByEmployee($employeeId, [], 5, 0);

        // Generate CSRF Token
        $data['csrf_token'] = Session::generateCsrfToken();

        $this->view('templates/header', $data);
        $this->view('employee/dashboard', $data);
        $this->view('templates/footer');
    }

    // 2. Perform Check-In
    public function checkin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('employee/dashboard');
            }

            $employeeId = Session::get('employee_id');
            $today = date('Y-m-d');
            $timeNow = date('H:i:s');

            // Verify if already checked in today
            $existing = $this->attendanceModel->getAttendanceByDate($employeeId, $today);
            if ($existing) {
                Session::setFlash('warning', 'Peringatan', 'Anda sudah melakukan absensi masuk hari ini.');
                $this->redirect('employee/dashboard');
            }

            $limitTime = $this->settingModel->getValue('working_hour_start', '08:00');
            
            // Read coordinates and photo
            $lat = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $lon = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            
            $photoBase64 = !empty($_POST['photo']) ? $_POST['photo'] : null;
            $photoIn = $this->saveBase64Image($photoBase64);

            if ($this->attendanceModel->checkIn($employeeId, $today, $timeNow, $limitTime, $lat, $lon, $photoIn)) {
                Session::setFlash('success', 'Absen Masuk Berhasil', 'Presensi masuk dicatat pada pukul ' . date('H:i', strtotime($timeNow)));
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat mencatat presensi masuk.');
            }
        }
        $this->redirect('employee/dashboard');
    }

    // 3. Perform Check-Out
    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('employee/dashboard');
            }

            $employeeId = Session::get('employee_id');
            $today = date('Y-m-d');
            $timeNow = date('H:i:s');

            // Verify check-in existence
            $existing = $this->attendanceModel->getAttendanceByDate($employeeId, $today);
            if (!$existing) {
                Session::setFlash('warning', 'Peringatan', 'Anda harus melakukan absensi masuk terlebih dahulu.');
                $this->redirect('employee/dashboard');
            }

            if (!empty($existing['check_out'])) {
                Session::setFlash('warning', 'Peringatan', 'Anda sudah melakukan absensi pulang hari ini.');
                $this->redirect('employee/dashboard');
            }

            // Read coordinates and photo
            $lat = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $lon = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            
            $photoBase64 = !empty($_POST['photo']) ? $_POST['photo'] : null;
            $photoOut = $this->saveBase64Image($photoBase64);

            if ($this->attendanceModel->checkOut($employeeId, $today, $timeNow, $lat, $lon, $photoOut)) {
                Session::setFlash('success', 'Absen Pulang Berhasil', 'Presensi pulang dicatat pada pukul ' . date('H:i', strtotime($timeNow)));
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat mencatat presensi pulang.');
            }
        }
        $this->redirect('employee/dashboard');
    }

    // 4. Riwayat Absensi Saya
    public function history() {
        $data['title'] = 'Riwayat Absensi Saya';
        $data['active_menu'] = 'history';

        $employeeId = Session::get('employee_id');
        
        $filters = [
            'month' => isset($_GET['month']) ? $_GET['month'] : '',
            'year' => isset($_GET['year']) ? $_GET['year'] : '',
            'status' => isset($_GET['status']) ? $_GET['status'] : '',
        ];

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $data['attendances'] = $this->attendanceModel->getHistoryByEmployee($employeeId, $filters, $limit, $offset);
        $totalRecords = $this->attendanceModel->countHistoryByEmployee($employeeId, $filters);

        $data['filters'] = $filters;
        $data['page'] = $page;
        $data['total_pages'] = ceil($totalRecords / $limit);
        $data['years'] = range(date('Y') - 5, date('Y') + 1);

        $this->view('templates/header', $data);
        $this->view('employee/attendance/history', $data);
        $this->view('templates/footer');
    }

    // 5. Pengajuan Izin Saya
    public function leave() {
        $data['title'] = 'Daftar Pengajuan Izin Saya';
        $data['active_menu'] = 'leave';

        $employeeId = Session::get('employee_id');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $data['requests'] = $this->leaveModel->getByEmployee($employeeId, $limit, $offset);
        $totalRecords = $this->leaveModel->countByEmployee($employeeId);

        $data['page'] = $page;
        $data['total_pages'] = ceil($totalRecords / $limit);

        $this->view('templates/header', $data);
        $this->view('employee/leave/index', $data);
        $this->view('templates/footer');
    }

    public function leave_create() {
        $data['title'] = 'Ajukan Izin Baru';
        $data['active_menu'] = 'leave';
        $data['csrf_token'] = Session::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('employee/leave_create');
            }

            $employeeId = Session::get('employee_id');
            $leaveType = $_POST['leave_type'];
            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_SPECIAL_CHARS);

            if (empty($leaveType) || empty($startDate) || empty($endDate) || empty($reason)) {
                Session::setFlash('warning', 'Peringatan', 'Semua kolom formulir wajib diisi.');
                $this->redirect('employee/leave_create');
            }

            if (strtotime($startDate) > strtotime($endDate)) {
                Session::setFlash('warning', 'Tanggal Tidak Valid', 'Tanggal mulai tidak boleh melebihi tanggal selesai.');
                $this->redirect('employee/leave_create');
            }

            // Check if there is an overlapping leave request approved/pending
            if ($this->leaveModel->hasOverlappingLeave($employeeId, $startDate, $endDate)) {
                Session::setFlash('warning', 'Tanggal Bentrok', 'Anda sudah mengajukan izin/cuti pada rentang tanggal tersebut.');
                $this->redirect('employee/leave_create');
            }

            // Handle Attachment upload
            $attachmentName = null;
            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['attachment']['tmp_name'];
                $fileName = $_FILES['attachment']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadDir = '../public/uploads/attachments/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $attachmentName = uniqid('attachment_') . '.' . $fileExtension;
                    move_uploaded_file($fileTmpPath, $uploadDir . $attachmentName);
                } else {
                    Session::setFlash('warning', 'Format Lampiran', 'Format file lampiran tidak diizinkan.');
                    $this->redirect('employee/leave_create');
                }
            }

            $leaveData = [
                'employee_id' => $employeeId,
                'leave_type' => $leaveType,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'reason' => $reason,
                'attachment' => $attachmentName
            ];

            if ($this->leaveModel->add($leaveData)) {
                Session::setFlash('success', 'Berhasil', 'Pengajuan izin Anda berhasil dikirim dan menunggu persetujuan.');
                $this->redirect('employee/leave');
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat mengirim pengajuan.');
                $this->redirect('employee/leave_create');
            }
        } else {
            $this->view('templates/header', $data);
            $this->view('employee/leave/create', $data);
            $this->view('templates/footer');
        }
    }

    // 6. Profil Karyawan Saya
    public function profile() {
        $data['title'] = 'Profil Saya';
        $data['active_menu'] = 'profile';
        $data['csrf_token'] = Session::generateCsrfToken();
        
        $employeeId = Session::get('employee_id');
        $data['employee'] = $this->employeeModel->getById($employeeId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('employee/profile');
            }

            $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
            $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
            $password = $_POST['password'];

            // Handle Profile Photo Edit
            $photoName = $data['employee']['photo'];
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['photo']['tmp_name'];
                $fileName = $_FILES['photo']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadDir = '../public/uploads/profile/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $photoName = uniqid('profile_') . '.' . $fileExtension;
                    if (move_uploaded_file($fileTmpPath, $uploadDir . $photoName)) {
                        // Delete old profile photo
                        if (!empty($data['employee']['photo']) && file_exists($uploadDir . $data['employee']['photo'])) {
                            unlink($uploadDir . $data['employee']['photo']);
                        }
                        // Refresh session photo path
                        Session::set('employee_photo', $photoName);
                    }
                }
            }

            // Update details
            $empData = [
                'nip' => $data['employee']['nip'],
                'phone' => $phone,
                'address' => $address,
                'position_id' => $data['employee']['position_id'],
                'department_id' => $data['employee']['department_id'],
                'photo' => $photoName,
                'status_aktif' => 1
            ];

            if (!empty($password)) {
                $this->userModel->changePassword($data['employee']['user_id'], $password);
            }

            if ($this->employeeModel->update($employeeId, $empData)) {
                Session::setFlash('success', 'Berhasil', 'Profil Anda berhasil diperbarui.');
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat memperbarui profil.');
            }
            $this->redirect('employee/profile');
        } else {
            $this->view('templates/header', $data);
            $this->view('employee/profile/index', $data);
            $this->view('templates/footer');
        }
    }

    // 7. Absensi Page View (Dedicated clock & GPS check-in/out page)
    public function absensi() {
        $data['title'] = 'Lakukan Absensi';
        $data['active_menu'] = 'absensi';
        
        $employeeId = Session::get('employee_id');
        $today = date('Y-m-d');

        // Fetch Today's Attendance
        $data['today_attendance'] = $this->attendanceModel->getAttendanceByDate($employeeId, $today);

        // Fetch working hours limit
        $data['working_hour_start'] = $this->settingModel->getValue('working_hour_start', '08:00');

        // Generate CSRF Token
        $data['csrf_token'] = Session::generateCsrfToken();

        $this->view('templates/header', $data);
        $this->view('employee/absensi/index', $data);
        $this->view('templates/footer');
    }

    // Helper to process base64 image
    private function saveBase64Image($base64String) {
        if (empty($base64String)) return null;
        
        $parts = explode(',', $base64String);
        if (count($parts) !== 2) return null;
        
        $data = base64_decode($parts[1]);
        $fileName = uniqid('cam_') . '_' . time() . '.jpg';
        $uploadDir = '../public/uploads/attendance/';
        
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $filePath = $uploadDir . $fileName;
        if (file_put_contents($filePath, $data)) {
            return $fileName;
        }
        return null;
    }
}
