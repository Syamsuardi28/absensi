<?php
class AdminController extends Controller {
    private $userModel;
    private $employeeModel;
    private $positionModel;
    private $departmentModel;
    private $attendanceModel;
    private $leaveModel;
    private $settingModel;

    public function __construct() {
        // Enforce Admin Access
        Session::checkAdmin();

        $this->userModel = $this->model('UserModel');
        $this->employeeModel = $this->model('EmployeeModel');
        $this->positionModel = $this->model('PositionModel');
        $this->departmentModel = $this->model('DepartmentModel');
        $this->attendanceModel = $this->model('AttendanceModel');
        $this->leaveModel = $this->model('LeaveModel');
        $this->settingModel = $this->model('SettingModel');
    }

    // 1. Dashboard & Analytics
    public function dashboard() {
        $data['title'] = 'Dashboard Admin';
        $data['active_menu'] = 'dashboard';
        
        $today = date('Y-m-d');
        $data['stats'] = $this->attendanceModel->getTodayStats($today);
        $data['total_employees'] = $this->employeeModel->getActiveEmployeesCount();

        // Chart Data (Presence for current month)
        $year = date('Y');
        $month = date('m');
        
        $rawChartData = $this->attendanceModel->getMonthlyChartData($year, $month);
        
        // Format daily presence count
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $chartHadir = array_fill(1, $daysInMonth, 0);
        $chartTerlambat = array_fill(1, $daysInMonth, 0);
        $chartLeave = array_fill(1, $daysInMonth, 0);
        
        foreach ($rawChartData as $row) {
            $day = (int)$row['day'];
            $status = $row['status'];
            $count = (int)$row['count'];
            
            if ($status === 'Hadir') {
                $chartHadir[$day] = $count;
            } elseif ($status === 'Terlambat') {
                $chartTerlambat[$day] = $count;
            } elseif (in_array($status, ['Izin', 'Sakit', 'Cuti'])) {
                $chartLeave[$day] += $count;
            }
        }
        
        $data['chart_days'] = range(1, $daysInMonth);
        $data['chart_hadir'] = array_values($chartHadir);
        $data['chart_terlambat'] = array_values($chartTerlambat);
        $data['chart_leave'] = array_values($chartLeave);
        
        // Top 3 Employees
        $data['top_employees'] = $this->attendanceModel->getTopEmployees($year, $month, 3);

        // Donut Chart Data
        $db = new Database();
        $db->query("SELECT status, COUNT(*) as count 
                    FROM attendances 
                    WHERE YEAR(attendance_date) = :year AND MONTH(attendance_date) = :month
                    GROUP BY status");
        $db->bind(':year', $year);
        $db->bind(':month', $month);
        $donutStats = $db->resultSet();

        $hadirCount = 0;
        $izinCount = 0;
        $sakitCount = 0;
        $alphaCount = $data['stats']['alpha']; // default to today's alpha as representative, or count
        foreach ($donutStats as $row) {
            if (in_array($row['status'], ['Hadir', 'Terlambat'])) {
                $hadirCount += (int)$row['count'];
            } elseif (in_array($row['status'], ['Izin', 'Cuti'])) {
                $izinCount += (int)$row['count'];
            } elseif ($row['status'] === 'Sakit') {
                $sakitCount += (int)$row['count'];
            } elseif ($row['status'] === 'Alpa') {
                $alphaCount += (int)$row['count'];
            }
        }
        $data['donut_data'] = [$hadirCount, $izinCount, $sakitCount, $alphaCount];

        // Dynamic Calendar Logs (Admin daily highlights)
        $db->query("SELECT DAY(attendance_date) as day, status, COUNT(*) as count 
                    FROM attendances 
                    WHERE YEAR(attendance_date) = :year AND MONTH(attendance_date) = :month
                    GROUP BY DAY(attendance_date), status");
        $db->bind(':year', $year);
        $db->bind(':month', $month);
        $calRows = $db->resultSet();
        
        $calLogs = [];
        foreach ($calRows as $row) {
            $dayKey = sprintf('%s-%02d-%02d', $year, $month, $row['day']);
            if (in_array($row['status'], ['Hadir', 'Terlambat'])) {
                $calLogs[$dayKey] = 'Hadir';
            } elseif (in_array($row['status'], ['Izin', 'Sakit', 'Cuti']) && !isset($calLogs[$dayKey])) {
                $calLogs[$dayKey] = 'Izin';
            }
        }
        $data['calendar_logs'] = $calLogs;

        // Unified Activity Timeline (Admin logs)
        $db->query("SELECT a.attendance_date, a.check_in, a.check_out, a.status, u.name 
                    FROM attendances a
                    JOIN employees e ON a.employee_id = e.id
                    JOIN users u ON e.user_id = u.id
                    ORDER BY a.created_at DESC LIMIT 5");
        $recentAttendances = $db->resultSet();

        $db->query("SELECT lr.created_at, lr.leave_type, lr.status, u.name 
                    FROM leave_requests lr
                    JOIN employees e ON lr.employee_id = e.id
                    JOIN users u ON e.user_id = u.id
                    ORDER BY lr.created_at DESC LIMIT 5");
        $recentLeaves = $db->resultSet();

        $timeline = [];
        foreach ($recentAttendances as $att) {
            $dateStr = $att['attendance_date'] . ' ' . ($att['check_in'] ?? '00:00:00');
            $timeline[] = [
                'timestamp' => strtotime($dateStr),
                'type' => strtolower($att['status']) === 'terlambat' ? 'check-in' : 'check-in',
                'title' => htmlspecialchars($att['name']) . ' - Check-In',
                'desc' => 'Status: ' . $att['status'] . ' pada ' . date('H:i', strtotime($att['check_in'])),
                'time' => date('d-m H:i', strtotime($dateStr))
            ];
            if (!empty($att['check_out'])) {
                $outStr = $att['attendance_date'] . ' ' . $att['check_out'];
                $timeline[] = [
                    'timestamp' => strtotime($outStr),
                    'type' => 'check-out',
                    'title' => htmlspecialchars($att['name']) . ' - Check-Out',
                    'desc' => 'Pulang pada pukul ' . date('H:i', strtotime($att['check_out'])),
                    'time' => date('d-m H:i', strtotime($outStr))
                ];
            }
        }
        foreach ($recentLeaves as $lv) {
            $timeline[] = [
                'timestamp' => strtotime($lv['created_at']),
                'type' => 'leave',
                'title' => htmlspecialchars($lv['name']) . ' - Pengajuan ' . $lv['leave_type'],
                'desc' => 'Status pengajuan: ' . $lv['status'],
                'time' => date('d-m H:i', strtotime($lv['created_at']))
            ];
        }
        
        usort($timeline, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });
        $data['timeline'] = array_slice($timeline, 0, 5);

        // System Settings
        $data['settings'] = $this->settingModel->getAllAsArray();

        $this->view('templates/header', $data);
        $this->view('admin/dashboard', $data);
        $this->view('templates/footer');
    }

    // 2. Karyawan Management (CRUD)
    public function employee() {
        $data['title'] = 'Kelola Karyawan';
        $data['active_menu'] = 'employee';

        $data['employees'] = $this->employeeModel->getAll(); // Fetch all for DataTables client-side paging

        $this->view('templates/header', $data);
        $this->view('admin/employee/index', $data);
        $this->view('templates/footer');
    }

    public function employee_add() {
        $data['title'] = 'Tambah Karyawan';
        $data['active_menu'] = 'employee';
        $data['positions'] = $this->positionModel->getAll();
        $data['departments'] = $this->departmentModel->getAll();
        $data['csrf_token'] = Session::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/employee_add');
            }

            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            $nip = filter_input(INPUT_POST, 'nip', FILTER_SANITIZE_SPECIAL_CHARS);
            $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
            $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
            $position_id = $_POST['position_id'];
            $department_id = $_POST['department_id'];
            $status_aktif = isset($_POST['status_aktif']) ? (int)$_POST['status_aktif'] : 1;

            if (empty($name) || empty($email) || empty($password) || empty($nip)) {
                Session::setFlash('warning', 'Peringatan', 'Nama, Email, Password, dan NIP wajib diisi.');
                $this->redirect('admin/employee_add');
            }

            // Check Duplicate Email in users
            if ($this->userModel->getUserByEmail($email)) {
                Session::setFlash('warning', 'Email Duplikat', 'Email ini sudah terdaftar.');
                $this->redirect('admin/employee_add');
            }

            // Check Duplicate NIP in employees
            $db = new Database();
            $db->query("SELECT id FROM employees WHERE nip = :nip");
            $db->bind(':nip', $nip);
            if ($db->single()) {
                Session::setFlash('warning', 'NIP Duplikat', 'NIP ini sudah terdaftar.');
                $this->redirect('admin/employee_add');
            }

            // Handle Profile Photo Upload
            $photoName = null;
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
                    move_uploaded_file($fileTmpPath, $uploadDir . $photoName);
                }
            }

            // Insert into users
            $userId = $this->userModel->createUser($name, $email, $password, 'karyawan');
            if ($userId) {
                // Insert into employees
                $empData = [
                    'user_id' => $userId,
                    'nip' => $nip,
                    'phone' => $phone,
                    'address' => $address,
                    'position_id' => $position_id,
                    'department_id' => $department_id,
                    'photo' => $photoName,
                    'status_aktif' => $status_aktif
                ];
                $this->employeeModel->add($empData);
                Session::setFlash('success', 'Berhasil', 'Karyawan baru berhasil ditambahkan.');
                $this->redirect('admin/employee');
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat menambahkan user.');
                $this->redirect('admin/employee_add');
            }
        } else {
            $this->view('templates/header', $data);
            $this->view('admin/employee/add', $data);
            $this->view('templates/footer');
        }
    }

    public function employee_edit($id) {
        $employee = $this->employeeModel->getById($id);
        if (!$employee) {
            Session::setFlash('error', 'Tidak Ditemukan', 'Data karyawan tidak ditemukan.');
            $this->redirect('admin/employee');
        }

        $data['title'] = 'Ubah Karyawan';
        $data['active_menu'] = 'employee';
        $data['employee'] = $employee;
        $data['positions'] = $this->positionModel->getAll();
        $data['departments'] = $this->departmentModel->getAll();
        $data['csrf_token'] = Session::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/employee_edit/' . $id);
            }

            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            $nip = filter_input(INPUT_POST, 'nip', FILTER_SANITIZE_SPECIAL_CHARS);
            $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
            $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
            $position_id = $_POST['position_id'];
            $department_id = $_POST['department_id'];
            $status_aktif = isset($_POST['status_aktif']) ? (int)$_POST['status_aktif'] : 1;

            if (empty($name) || empty($email) || empty($nip)) {
                Session::setFlash('warning', 'Peringatan', 'Nama, Email, dan NIP wajib diisi.');
                $this->redirect('admin/employee_edit/' . $id);
            }

            // Check Duplicate Email excluding self
            $db = new Database();
            $db->query("SELECT id FROM users WHERE email = :email AND id != :user_id");
            $db->bind(':email', $email);
            $db->bind(':user_id', $employee['user_id']);
            if ($db->single()) {
                Session::setFlash('warning', 'Email Duplikat', 'Email ini sudah terdaftar oleh pengguna lain.');
                $this->redirect('admin/employee_edit/' . $id);
            }

            // Check Duplicate NIP excluding self
            $db->query("SELECT id FROM employees WHERE nip = :nip AND id != :id");
            $db->bind(':nip', $nip);
            $db->bind(':id', $id);
            if ($db->single()) {
                Session::setFlash('warning', 'NIP Duplikat', 'NIP ini sudah terdaftar oleh karyawan lain.');
                $this->redirect('admin/employee_edit/' . $id);
            }

            // Handle Photo Upload
            $photoName = $employee['photo'];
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
                        // Delete old photo if exists
                        if (!empty($employee['photo']) && file_exists($uploadDir . $employee['photo'])) {
                            unlink($uploadDir . $employee['photo']);
                        }
                    }
                }
            }

            // Update user details
            $this->userModel->updateProfile($employee['user_id'], $name, $email);
            if (!empty($password)) {
                $this->userModel->changePassword($employee['user_id'], $password);
            }

            // Update employee details
            $empData = [
                'nip' => $nip,
                'phone' => $phone,
                'address' => $address,
                'position_id' => $position_id,
                'department_id' => $department_id,
                'photo' => $photoName,
                'status_aktif' => $status_aktif
            ];
            
            if ($this->employeeModel->update($id, $empData)) {
                Session::setFlash('success', 'Berhasil', 'Data karyawan berhasil diubah.');
                $this->redirect('admin/employee');
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat menyimpan data.');
                $this->redirect('admin/employee_edit/' . $id);
            }
        } else {
            $this->view('templates/header', $data);
            $this->view('admin/employee/edit', $data);
            $this->view('templates/footer');
        }
    }

    public function employee_detail($id) {
        $employee = $this->employeeModel->getById($id);
        if (!$employee) {
            Session::setFlash('error', 'Tidak Ditemukan', 'Data karyawan tidak ditemukan.');
            $this->redirect('admin/employee');
        }

        $data['title'] = 'Detail Karyawan';
        $data['active_menu'] = 'employee';
        $data['employee'] = $employee;

        // Fetch recent attendance
        $data['recent_attendances'] = $this->attendanceModel->getHistoryByEmployee($id, [], 5, 0);

        $this->view('templates/header', $data);
        $this->view('admin/employee/detail', $data);
        $this->view('templates/footer');
    }

    public function employee_delete($id) {
        $employee = $this->employeeModel->getById($id);
        if ($employee) {
            // Delete user, which cascades to employee in DB
            $this->userModel->deleteUser($employee['user_id']);
            
            // Delete physical profile picture
            if (!empty($employee['photo'])) {
                $photoPath = '../public/uploads/profile/' . $employee['photo'];
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }
            Session::setFlash('success', 'Berhasil', 'Karyawan berhasil dihapus.');
        } else {
            Session::setFlash('error', 'Gagal', 'Data karyawan tidak ditemukan.');
        }
        $this->redirect('admin/employee');
    }

    // 3. Jabatan Management (CRUD)
    public function position() {
        $data['title'] = 'Kelola Jabatan';
        $data['active_menu'] = 'position';
        $data['positions'] = $this->positionModel->getAll();
        $data['csrf_token'] = Session::generateCsrfToken();

        $this->view('templates/header', $data);
        $this->view('admin/position/index', $data);
        $this->view('templates/footer');
    }

    public function position_add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/position');
            }

            $name = filter_input(INPUT_POST, 'position_name', FILTER_SANITIZE_SPECIAL_CHARS);
            if (empty($name)) {
                Session::setFlash('warning', 'Peringatan', 'Nama jabatan tidak boleh kosong.');
            } else {
                $this->positionModel->add($name);
                Session::setFlash('success', 'Berhasil', 'Jabatan baru berhasil ditambahkan.');
            }
        }
        $this->redirect('admin/position');
    }

    public function position_edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/position');
            }

            $name = filter_input(INPUT_POST, 'position_name', FILTER_SANITIZE_SPECIAL_CHARS);
            if (empty($name)) {
                Session::setFlash('warning', 'Peringatan', 'Nama jabatan tidak boleh kosong.');
            } else {
                $this->positionModel->update($id, $name);
                Session::setFlash('success', 'Berhasil', 'Nama jabatan berhasil diperbarui.');
            }
        }
        $this->redirect('admin/position');
    }

    public function position_delete($id) {
        if ($this->positionModel->delete($id)) {
            Session::setFlash('success', 'Berhasil', 'Jabatan berhasil dihapus.');
        } else {
            Session::setFlash('error', 'Gagal', 'Jabatan tidak dapat dihapus karena masih digunakan.');
        }
        $this->redirect('admin/position');
    }

    // 4. Departemen Management (CRUD)
    public function department() {
        $data['title'] = 'Kelola Departemen';
        $data['active_menu'] = 'department';
        $data['departments'] = $this->departmentModel->getAll();
        $data['csrf_token'] = Session::generateCsrfToken();

        $this->view('templates/header', $data);
        $this->view('admin/department/index', $data);
        $this->view('templates/footer');
    }

    public function department_add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/department');
            }

            $name = filter_input(INPUT_POST, 'department_name', FILTER_SANITIZE_SPECIAL_CHARS);
            if (empty($name)) {
                Session::setFlash('warning', 'Peringatan', 'Nama departemen tidak boleh kosong.');
            } else {
                $this->departmentModel->add($name);
                Session::setFlash('success', 'Berhasil', 'Departemen baru berhasil ditambahkan.');
            }
        }
        $this->redirect('admin/department');
    }

    public function department_edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/department');
            }

            $name = filter_input(INPUT_POST, 'department_name', FILTER_SANITIZE_SPECIAL_CHARS);
            if (empty($name)) {
                Session::setFlash('warning', 'Peringatan', 'Nama departemen tidak boleh kosong.');
            } else {
                $this->departmentModel->update($id, $name);
                Session::setFlash('success', 'Berhasil', 'Nama departemen berhasil diperbarui.');
            }
        }
        $this->redirect('admin/department');
    }

    public function department_delete($id) {
        if ($this->departmentModel->delete($id)) {
            Session::setFlash('success', 'Berhasil', 'Departemen berhasil dihapus.');
        } else {
            Session::setFlash('error', 'Gagal', 'Departemen tidak dapat dihapus karena masih digunakan.');
        }
        $this->redirect('admin/department');
    }

    // 5. Presensi / Attendance History
    public function attendance() {
        $data['title'] = 'Daftar Kehadiran Karyawan';
        $data['active_menu'] = 'attendance';

        // Filter parameters
        $filters = [
            'date' => isset($_GET['date']) ? $_GET['date'] : '',
            'month' => isset($_GET['month']) ? $_GET['month'] : '',
            'year' => isset($_GET['year']) ? $_GET['year'] : '',
            'status' => isset($_GET['status']) ? $_GET['status'] : '',
            'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
        ];

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $data['attendances'] = $this->attendanceModel->getAllAttendances($filters, $limit, $offset);
        $totalRecords = $this->attendanceModel->countAllAttendances($filters);
        
        $data['filters'] = $filters;
        $data['page'] = $page;
        $data['total_pages'] = ceil($totalRecords / $limit);

        // Get limits for filters
        $data['years'] = range(date('Y') - 5, date('Y') + 1);

        $this->view('templates/header', $data);
        $this->view('admin/attendance/index', $data);
        $this->view('templates/footer');
    }

    // 6. Persetujuan Izin / Leave Approvals
    public function leave() {
        $data['title'] = 'Persetujuan Izin Karyawan';
        $data['active_menu'] = 'leave';

        $filters = [
            'status' => isset($_GET['status']) ? $_GET['status'] : '',
            'leave_type' => isset($_GET['leave_type']) ? $_GET['leave_type'] : '',
            'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
        ];

        $data['requests'] = $this->leaveModel->getAll($filters); // Fetch all for DataTables client-side paging
        $data['filters'] = $filters;
        $data['csrf_token'] = Session::generateCsrfToken();

        $this->view('templates/header', $data);
        $this->view('admin/leave/index', $data);
        $this->view('templates/footer');
    }

    public function leave_action() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/leave');
            }

            $id = (int)$_POST['id'];
            $status = $_POST['status']; // Approved or Rejected
            $adminNote = filter_input(INPUT_POST, 'admin_note', FILTER_SANITIZE_SPECIAL_CHARS);

            $request = $this->leaveModel->getById($id);
            if (!$request) {
                Session::setFlash('error', 'Tidak Ditemukan', 'Pengajuan izin tidak ditemukan.');
                $this->redirect('admin/leave');
            }

            $approvedBy = Session::get('user_id');
            
            // Execute approval status update
            if ($this->leaveModel->updateStatus($id, $status, $adminNote, $approvedBy)) {
                // If Approved: Generate check-in/out attendance entries automatically!
                if ($status === 'Approved') {
                    $this->attendanceModel->createLeaveAttendance(
                        $request['employee_id'], 
                        $request['start_date'], 
                        $request['end_date'], 
                        $request['leave_type']
                    );
                } 
                // If Rejected (was previously approved maybe, or just cleaning up):
                elseif ($status === 'Rejected') {
                    $this->attendanceModel->deleteLeaveAttendance(
                        $request['employee_id'], 
                        $request['start_date'], 
                        $request['end_date']
                    );
                }
                
                Session::setFlash('success', 'Berhasil', 'Status pengajuan izin berhasil diperbarui menjadi: ' . $status);
            } else {
                Session::setFlash('error', 'Gagal', 'Terjadi kesalahan saat memperbarui status.');
            }
        }
        $this->redirect('admin/leave');
    }

    // 7. Pengaturan Jam Kerja
    public function settings() {
        $data['title'] = 'Pengaturan Jam Kerja & Perusahaan';
        $data['active_menu'] = 'settings';
        $data['csrf_token'] = Session::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('admin/settings');
            }

            $workingHour = $_POST['working_hour_start'];
            $companyName = filter_input(INPUT_POST, 'company_name', FILTER_SANITIZE_SPECIAL_CHARS);
            $companyPhone = filter_input(INPUT_POST, 'company_phone', FILTER_SANITIZE_SPECIAL_CHARS);
            $companyAddress = filter_input(INPUT_POST, 'company_address', FILTER_SANITIZE_SPECIAL_CHARS);

            $this->settingModel->updateValue('working_hour_start', $workingHour);
            $this->settingModel->updateValue('company_name', $companyName);
            $this->settingModel->updateValue('company_phone', $companyPhone);
            $this->settingModel->updateValue('company_address', $companyAddress);

            Session::setFlash('success', 'Berhasil', 'Pengaturan sistem berhasil disimpan.');
            $this->redirect('admin/settings');
        } else {
            $data['settings'] = $this->settingModel->getAllAsArray();
            $this->view('templates/header', $data);
            $this->view('admin/settings/index', $data);
            $this->view('templates/footer');
        }
    }

    // 8. Laporan & Exports Selection
    public function reports() {
        $data['title'] = 'Laporan Kehadiran Karyawan';
        $data['active_menu'] = 'reports';
        
        $data['years'] = range(date('Y') - 5, date('Y') + 1);
        $data['departments'] = $this->departmentModel->getAll();

        $this->view('templates/header', $data);
        $this->view('admin/reports/index', $data);
        $this->view('templates/footer');
    }
}
