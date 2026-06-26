<?php
class LeaveModel extends Model {
    public function add($data) {
        $this->db->query("INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, reason, attachment, status) 
                          VALUES (:employee_id, :leave_type, :start_date, :end_date, :reason, :attachment, 'Pending')");
        $this->db->bind(':employee_id', $data['employee_id']);
        $this->db->bind(':leave_type', $data['leave_type']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':reason', $data['reason']);
        $this->db->bind(':attachment', $data['attachment']);
        return $this->db->execute();
    }

    public function getById($id) {
        $this->db->query("SELECT lr.*, u.name, e.nip, d.department_name, p.position_name, admin.name as admin_name
                          FROM leave_requests lr
                          JOIN employees e ON lr.employee_id = e.id
                          JOIN users u ON e.user_id = u.id
                          LEFT JOIN departments d ON e.department_id = d.id
                          LEFT JOIN positions p ON e.position_id = p.id
                          LEFT JOIN users admin ON lr.approved_by = admin.id
                          WHERE lr.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getByEmployee($employeeId, $limit = null, $offset = null) {
        $sql = "SELECT * FROM leave_requests WHERE employee_id = :employee_id ORDER BY created_at DESC";
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }
        return $this->db->resultSet();
    }

    public function countByEmployee($employeeId) {
        $this->db->query("SELECT COUNT(*) as count FROM leave_requests WHERE employee_id = :employee_id");
        $this->db->bind(':employee_id', $employeeId);
        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }

    public function getAll($filters = [], $limit = null, $offset = null) {
        $sql = "SELECT lr.*, u.name, e.nip, d.department_name, p.position_name 
                FROM leave_requests lr
                JOIN employees e ON lr.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN positions p ON e.position_id = p.id
                WHERE 1=1";

        if (!empty($filters['status'])) {
            $sql .= " AND lr.status = :status";
        }
        if (!empty($filters['leave_type'])) {
            $sql .= " AND lr.leave_type = :leave_type";
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (u.name LIKE :search OR e.nip LIKE :search)";
        }

        $sql .= " ORDER BY lr.created_at DESC";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $this->db->query($sql);
        
        if (!empty($filters['status'])) {
            $this->db->bind(':status', $filters['status']);
        }
        if (!empty($filters['leave_type'])) {
            $this->db->bind(':leave_type', $filters['leave_type']);
        }
        if (!empty($filters['search'])) {
            $this->db->bind(':search', "%" . $filters['search'] . "%");
        }

        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }

    public function countAll($filters = []) {
        $sql = "SELECT COUNT(*) as count 
                FROM leave_requests lr
                JOIN employees e ON lr.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                WHERE 1=1";

        if (!empty($filters['status'])) {
            $sql .= " AND lr.status = :status";
        }
        if (!empty($filters['leave_type'])) {
            $sql .= " AND lr.leave_type = :leave_type";
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (u.name LIKE :search OR e.nip LIKE :search)";
        }

        $this->db->query($sql);

        if (!empty($filters['status'])) {
            $this->db->bind(':status', $filters['status']);
        }
        if (!empty($filters['leave_type'])) {
            $this->db->bind(':leave_type', $filters['leave_type']);
        }
        if (!empty($filters['search'])) {
            $this->db->bind(':search', "%" . $filters['search'] . "%");
        }

        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }

    public function updateStatus($id, $status, $adminNote, $approvedBy) {
        $this->db->query("UPDATE leave_requests 
                          SET status = :status, admin_note = :admin_note, approved_by = :approved_by, approved_at = NOW() 
                          WHERE id = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':admin_note', $adminNote);
        $this->db->bind(':approved_by', $approvedBy);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Check if there is an overlapping leave request already approved or pending for this employee
    public function hasOverlappingLeave($employeeId, $startDate, $endDate, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM leave_requests 
                WHERE employee_id = :employee_id 
                AND status != 'Rejected'
                AND (
                    (start_date BETWEEN :start_date1 AND :end_date1) OR
                    (end_date BETWEEN :start_date2 AND :end_date2) OR
                    (:start_date3 BETWEEN start_date AND end_date)
                )";
        
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
        }

        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':start_date1', $startDate);
        $this->db->bind(':end_date1', $endDate);
        $this->db->bind(':start_date2', $startDate);
        $this->db->bind(':end_date2', $endDate);
        $this->db->bind(':start_date3', $startDate);
        
        if ($excludeId !== null) {
            $this->db->bind(':exclude_id', $excludeId);
        }

        $row = $this->db->single();
        return $row && (int)$row['count'] > 0;
    }
}
