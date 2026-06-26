<?php
class EmployeeModel extends Model {
    public function getAll($search = '', $limit = null, $offset = null) {
        $sql = "SELECT e.*, u.name, u.email, u.role, p.position_name, d.department_name 
                FROM employees e
                JOIN users u ON e.user_id = u.id
                LEFT JOIN positions p ON e.position_id = p.id
                LEFT JOIN departments d ON e.department_id = d.id";
        
        $hasSearch = !empty($search);
        if ($hasSearch) {
            $sql .= " WHERE u.name LIKE :search OR e.nip LIKE :search OR u.email LIKE :search";
        }
        
        $sql .= " ORDER BY e.nip ASC";
        
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $this->db->query($sql);
        if ($hasSearch) {
            $this->db->bind(':search', "%$search%");
        }
        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }
        
        return $this->db->resultSet();
    }

    public function countAll($search = '') {
        $sql = "SELECT COUNT(*) as count 
                FROM employees e
                JOIN users u ON e.user_id = u.id";
        
        $hasSearch = !empty($search);
        if ($hasSearch) {
            $sql .= " WHERE u.name LIKE :search OR e.nip LIKE :search OR u.email LIKE :search";
        }
        
        $this->db->query($sql);
        if ($hasSearch) {
            $this->db->bind(':search', "%$search%");
        }
        
        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }

    public function getById($id) {
        $this->db->query("SELECT e.*, u.name, u.email, u.role, p.position_name, d.department_name 
                          FROM employees e
                          JOIN users u ON e.user_id = u.id
                          LEFT JOIN positions p ON e.position_id = p.id
                          LEFT JOIN departments d ON e.department_id = d.id
                          WHERE e.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getByUserId($userId) {
        $this->db->query("SELECT e.*, u.name, u.email, u.role, p.position_name, d.department_name 
                          FROM employees e
                          JOIN users u ON e.user_id = u.id
                          LEFT JOIN positions p ON e.position_id = p.id
                          LEFT JOIN departments d ON e.department_id = d.id
                          WHERE e.user_id = :userId");
        $this->db->bind(':userId', $userId);
        return $this->db->single();
    }

    public function add($data) {
        $this->db->query("INSERT INTO employees (user_id, nip, phone, address, position_id, department_id, photo, status_aktif) 
                          VALUES (:user_id, :nip, :phone, :address, :position_id, :department_id, :photo, :status_aktif)");
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':nip', $data['nip']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':position_id', $data['position_id'] ? $data['position_id'] : null);
        $this->db->bind(':department_id', $data['department_id'] ? $data['department_id'] : null);
        $this->db->bind(':photo', $data['photo']);
        $this->db->bind(':status_aktif', $data['status_aktif']);
        return $this->db->execute();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE employees SET 
                            nip = :nip, 
                            phone = :phone, 
                            address = :address, 
                            position_id = :position_id, 
                            department_id = :department_id, 
                            photo = :photo, 
                            status_aktif = :status_aktif 
                          WHERE id = :id");
        $this->db->bind(':nip', $data['nip']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':position_id', $data['position_id'] ? $data['position_id'] : null);
        $this->db->bind(':department_id', $data['department_id'] ? $data['department_id'] : null);
        $this->db->bind(':photo', $data['photo']);
        $this->db->bind(':status_aktif', $data['status_aktif']);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function updatePhoto($id, $photo) {
        $this->db->query("UPDATE employees SET photo = :photo WHERE id = :id");
        $this->db->bind(':photo', $photo);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getActiveEmployeesCount() {
        $this->db->query("SELECT COUNT(*) as count FROM employees WHERE status_aktif = 1");
        $row = $this->db->single();
        return $row ? (int)$row['count'] : 0;
    }
}
