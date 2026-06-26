<?php
class AttendanceController extends Controller {
    private $employeeModel;
    private $attendanceModel;
    private $departmentModel;
    private $settingModel;

    public function __construct() {
        // Enforce Login & Admin checks
        Session::checkAdmin();
        
        $this->employeeModel = $this->model('EmployeeModel');
        $this->attendanceModel = $this->model('AttendanceModel');
        $this->departmentModel = $this->model('DepartmentModel');
        $this->settingModel = $this->model('SettingModel');
    }

    // Report Router (Print or Export)
    public function report() {
        $type = isset($_GET['type']) ? $_GET['type'] : 'daily';
        $action = isset($_GET['action']) ? $_GET['action'] : 'print';
        $departmentId = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;

        // Fetch company settings
        $companyName = $this->settingModel->getValue('company_name', 'PT. Solusi Teknologi Nusantara');
        $companyPhone = $this->settingModel->getValue('company_phone', '021-99988877');
        $companyAddress = $this->settingModel->getValue('company_address', 'Jakarta, Indonesia');

        // Fetch department name if selected
        $deptName = 'Semua Departemen';
        if ($departmentId) {
            $dept = $this->departmentModel->getById($departmentId);
            if ($dept) {
                $deptName = $dept['department_name'];
            }
        }

        // Fetch Data based on report type
        $results = [];
        $title = '';

        $db = new Database();

        if ($type === 'daily') {
            $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
            $title = 'Laporan Absensi Harian - ' . date('d-m-Y', strtotime($date));
            
            $sql = "SELECT e.nip, u.name, d.department_name, p.position_name,
                           a.check_in, a.check_out, 
                           COALESCE(a.status, 'Alpa') as status
                    FROM employees e
                    JOIN users u ON e.user_id = u.id
                    LEFT JOIN departments d ON e.department_id = d.id
                    LEFT JOIN positions p ON e.position_id = p.id
                    LEFT JOIN attendances a ON e.id = a.employee_id AND a.attendance_date = :date
                    WHERE e.status_aktif = 1";
            
            if ($departmentId) {
                $sql .= " AND e.department_id = :department_id";
            }
            $sql .= " ORDER BY e.nip ASC";
            
            $db->query($sql);
            $db->bind(':date', $date);
            if ($departmentId) {
                $db->bind(':department_id', $departmentId);
            }
            $results = $db->resultSet();

        } elseif ($type === 'monthly') {
            $month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
            $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
            
            $months = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            $title = 'Laporan Absensi Bulanan - ' . $months[$month] . ' ' . $year;

            $sql = "SELECT a.attendance_date, e.nip, u.name, d.department_name, a.check_in, a.check_out, a.status 
                    FROM attendances a
                    JOIN employees e ON a.employee_id = e.id
                    JOIN users u ON e.user_id = u.id
                    LEFT JOIN departments d ON e.department_id = d.id
                    WHERE YEAR(a.attendance_date) = :year AND MONTH(a.attendance_date) = :month";
            
            if ($departmentId) {
                $sql .= " AND e.department_id = :department_id";
            }
            $sql .= " ORDER BY a.attendance_date ASC, e.nip ASC";

            $db->query($sql);
            $db->bind(':year', $year);
            $db->bind(':month', $month);
            if ($departmentId) {
                $db->bind(':department_id', $departmentId);
            }
            $results = $db->resultSet();

        } elseif ($type === 'yearly') {
            $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
            $title = 'Laporan Absensi Tahunan - ' . $year;

            $sql = "SELECT a.attendance_date, e.nip, u.name, d.department_name, a.check_in, a.check_out, a.status 
                    FROM attendances a
                    JOIN employees e ON a.employee_id = e.id
                    JOIN users u ON e.user_id = u.id
                    LEFT JOIN departments d ON e.department_id = d.id
                    WHERE YEAR(a.attendance_date) = :year";
            
            if ($departmentId) {
                $sql .= " AND e.department_id = :department_id";
            }
            $sql .= " ORDER BY a.attendance_date ASC, e.nip ASC";

            $db->query($sql);
            $db->bind(':year', $year);
            if ($departmentId) {
                $db->bind(':department_id', $departmentId);
            }
            $results = $db->resultSet();
        }

        // Action routing
        if ($action === 'print') {
            $data = [
                'title' => $title,
                'type' => $type,
                'results' => $results,
                'company_name' => $companyName,
                'company_phone' => $companyPhone,
                'company_address' => $companyAddress,
                'department_name' => $deptName
            ];
            $this->view('admin/reports/print', $data);
        } elseif ($action === 'export') {
            $this->exportCSV($title, $type, $results);
        }
    }

    // Export CSV Helper
    private function exportCSV($title, $type, $results) {
        $filename = strtolower(str_replace(' ', '-', $title)) . '-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Output CSV header/meta
        fputcsv($output, [$title]);
        fputcsv($output, []); // empty row spacer

        if ($type === 'daily') {
            fputcsv($output, ['No', 'NIP', 'Nama Karyawan', 'Departemen', 'Jabatan', 'Jam Masuk', 'Jam Pulang', 'Status']);
            $no = 1;
            foreach ($results as $row) {
                fputcsv($output, [
                    $no++,
                    $row['nip'],
                    $row['name'],
                    $row['department_name'] ? $row['department_name'] : '-',
                    $row['position_name'] ? $row['position_name'] : '-',
                    $row['check_in'] ? $row['check_in'] : '-',
                    $row['check_out'] ? $row['check_out'] : '-',
                    $row['status']
                ]);
            }
        } else {
            // Monthly / Yearly
            fputcsv($output, ['No', 'Tanggal', 'NIP', 'Nama Karyawan', 'Departemen', 'Jam Masuk', 'Jam Pulang', 'Status']);
            $no = 1;
            foreach ($results as $row) {
                fputcsv($output, [
                    $no++,
                    date('d-m-Y', strtotime($row['attendance_date'])),
                    $row['nip'],
                    $row['name'],
                    $row['department_name'] ? $row['department_name'] : '-',
                    $row['check_in'] ? $row['check_in'] : '-',
                    $row['check_out'] ? $row['check_out'] : '-',
                    $row['status']
                ]);
            }
        }
        
        fclose($output);
        exit;
    }
}
