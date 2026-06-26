<?php
class AttendanceModel extends Model {
    // Get attendance record for an employee on a specific date
    public function getAttendanceByDate($employeeId, $date) {
        $this->db->query("SELECT * FROM attendances WHERE employee_id = :employee_id AND attendance_date = :date");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':date', $date);
        return $this->db->single();
    }

    // Perform check-in with GPS
    public function checkIn($employeeId, $date, $checkInTime, $limitTime, $lat = null, $lon = null, $photoIn = null) {
        // Calculate status
        $status = 'Hadir';
        if (strtotime($checkInTime) > strtotime($limitTime)) {
            $status = 'Terlambat';
        }

        $this->db->query("INSERT INTO attendances (employee_id, attendance_date, check_in, status, latitude_in, longitude_in, photo_in) 
                          VALUES (:employee_id, :date, :check_in, :status, :lat, :lon, :photo_in)");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':date', $date);
        $this->db->bind(':check_in', $checkInTime);
        $this->db->bind(':status', $status);
        $this->db->bind(':lat', $lat ? (float)$lat : null);
        $this->db->bind(':lon', $lon ? (float)$lon : null);
        $this->db->bind(':photo_in', $photoIn);
        return $this->db->execute();
    }

    // Perform check-out with GPS
    public function checkOut($employeeId, $date, $checkOutTime, $lat = null, $lon = null, $photoOut = null) {
        $this->db->query("UPDATE attendances SET check_out = :check_out, latitude_out = :lat, longitude_out = :lon, photo_out = :photo_out 
                          WHERE employee_id = :employee_id AND attendance_date = :date AND check_out IS NULL");
        $this->db->bind(':check_out', $checkOutTime);
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':date', $date);
        $this->db->bind(':lat', $lat ? (float)$lat : null);
        $this->db->bind(':lon', $lon ? (float)$lon : null);
        $this->db->bind(':photo_out', $photoOut);
        return $this->db->execute();
    }

    // Get attendance history for an employee
    public function getHistoryByEmployee($employeeId, $filters = [], $limit = null, $offset = null) {
        $sql = "SELECT * FROM attendances WHERE employee_id = :employee_id";
        
        $sql .= $this->buildFilterQuery($filters);
        $sql .= " ORDER BY attendance_date DESC";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->bindFilterParams($filters, false);

        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }

    // Count history for pagination
    public function countHistoryByEmployee($employeeId, $filters = []) {
        $sql = "SELECT COUNT(*) as count FROM attendances WHERE employee_id = :employee_id";
        $sql .= $this->buildFilterQuery($filters);

        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->bindFilterParams($filters, false);

        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }

    // Get all attendances (Admin view)
    public function getAllAttendances($filters = [], $limit = null, $offset = null) {
        $sql = "SELECT a.*, u.name, e.nip, d.department_name, p.position_name 
                FROM attendances a
                JOIN employees e ON a.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN positions p ON e.position_id = p.id
                WHERE 1=1";

        $sql .= $this->buildFilterQuery($filters, true);
        $sql .= " ORDER BY a.attendance_date DESC, a.check_in DESC";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $this->db->query($sql);
        $this->bindFilterParams($filters, true);

        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }

    // Count all attendances (Admin pagination)
    public function countAllAttendances($filters = []) {
        $sql = "SELECT COUNT(*) as count 
                FROM attendances a
                JOIN employees e ON a.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                WHERE 1=1";

        $sql .= $this->buildFilterQuery($filters, true);

        $this->db->query($sql);
        $this->bindFilterParams($filters, true);

        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }

    // Helper for filter query building
    private function buildFilterQuery($filters, $isAdmin = false) {
        $sql = "";
        $prefix = $isAdmin ? "a." : "";

        if (!empty($filters['date'])) {
            $sql .= " AND {$prefix}attendance_date = :date";
        }
        if (!empty($filters['month'])) {
            $sql .= " AND MONTH({$prefix}attendance_date) = :month";
        }
        if (!empty($filters['year'])) {
            $sql .= " AND YEAR({$prefix}attendance_date) = :year";
        }
        if (!empty($filters['status'])) {
            $sql .= " AND {$prefix}status = :status";
        }
        if ($isAdmin && !empty($filters['search'])) {
            $sql .= " AND (u.name LIKE :search_name OR e.nip LIKE :search_nip)";
        }
        return $sql;
    }

    // Helper to bind filter params
    private function bindFilterParams($filters, $isAdmin = false) {
        if (!empty($filters['date'])) {
            $this->db->bind(':date', $filters['date']);
        }
        if (!empty($filters['month'])) {
            $this->db->bind(':month', (int)$filters['month'], PDO::PARAM_INT);
        }
        if (!empty($filters['year'])) {
            $this->db->bind(':year', (int)$filters['year'], PDO::PARAM_INT);
        }
        if (!empty($filters['status'])) {
            $this->db->bind(':status', $filters['status']);
        }
        if ($isAdmin && !empty($filters['search'])) {
            $this->db->bind(':search_name', "%" . $filters['search'] . "%");
            $this->db->bind(':search_nip', "%" . $filters['search'] . "%");
        }
    }

    // Fetch stats for today
    public function getTodayStats($date) {
        $stats = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
            'sakit' => 0,
            'cuti' => 0,
            'alpha' => 0
        ];

        // Fetch present counts
        $this->db->query("SELECT status, COUNT(*) as count FROM attendances WHERE attendance_date = :date GROUP BY status");
        $this->db->bind(':date', $date);
        $results = $this->db->resultSet();

        $totalCheckedInOrLeave = 0;
        foreach ($results as $row) {
            $statusLower = strtolower($row['status']);
            if (array_key_exists($statusLower, $stats)) {
                $stats[$statusLower] = (int)$row['count'];
            }
            $totalCheckedInOrLeave += (int)$row['count'];
        }

        // Fetch active employee count
        $this->db->query("SELECT COUNT(*) as count FROM employees WHERE status_aktif = 1");
        $empRow = $this->db->single();
        $totalActive = $empRow ? (int)$empRow['count'] : 0;

        // Alpha is active employees who didn't check in and are not on leave today
        $stats['alpha'] = max(0, $totalActive - $totalCheckedInOrLeave);

        return $stats;
    }

    // Monthly attendance data (for chart)
    public function getMonthlyChartData($year, $month) {
        // Query presence counts grouped by day
        $this->db->query("SELECT DAY(attendance_date) as day, status, COUNT(*) as count 
                          FROM attendances 
                          WHERE YEAR(attendance_date) = :year AND MONTH(attendance_date) = :month
                          GROUP BY DAY(attendance_date), status");
        $this->db->bind(':year', $year);
        $this->db->bind(':month', $month);
        return $this->db->resultSet();
    }

    // Auto-create leave attendance records (run on leave approval)
    public function createLeaveAttendance($employeeId, $startDate, $endDate, $leaveType) {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $end->modify('+1 day'); // inclusive

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($start, $interval ,$end);

        foreach($daterange as $date){
            $dateStr = $date->format("Y-m-d");
            
            // Check if record exists, insert or ignore
            $this->db->query("INSERT INTO attendances (employee_id, attendance_date, status) 
                              VALUES (:employee_id, :date, :status) 
                              ON DUPLICATE KEY UPDATE status = :status, check_in = NULL, check_out = NULL");
            $this->db->bind(':employee_id', $employeeId);
            $this->db->bind(':date', $dateStr);
            $this->db->bind(':status', $leaveType);
            $this->db->execute();
        }
        return true;
    }

    // Delete attendance records in range (run on leave rejection or delete)
    public function deleteLeaveAttendance($employeeId, $startDate, $endDate) {
        $this->db->query("DELETE FROM attendances 
                          WHERE employee_id = :employee_id 
                          AND attendance_date BETWEEN :start_date AND :end_date 
                          AND check_in IS NULL AND check_out IS NULL");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':start_date', $startDate);
        $this->db->bind(':end_date', $endDate);
        return $this->db->execute();
    }

    // Get top performing employees based on presence
    public function getTopEmployees($year, $month, $limit = 3) {
        $this->db->query("SELECT e.id, e.nip, u.name, e.photo, p.position_name,
                                 SUM(CASE WHEN a.status IN ('Hadir', 'Terlambat') THEN 1 ELSE 0 END) as present_days,
                                 COUNT(a.id) as logged_days
                          FROM employees e
                          JOIN users u ON e.user_id = u.id
                          LEFT JOIN positions p ON e.position_id = p.id
                          LEFT JOIN attendances a ON e.id = a.employee_id AND YEAR(a.attendance_date) = :year AND MONTH(a.attendance_date) = :month
                          WHERE e.status_aktif = 1
                          GROUP BY e.id
                          ORDER BY present_days DESC, u.name ASC
                          LIMIT :limit");
        $this->db->bind(':year', (int)$year);
        $this->db->bind(':month', (int)$month);
        $this->db->bind(':limit', (int)$limit);
        return $this->db->resultSet();
    }
}
