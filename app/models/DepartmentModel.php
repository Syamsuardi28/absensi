<?php
class DepartmentModel extends Model {
    public function getAll() {
        $this->db->query("SELECT * FROM departments ORDER BY department_name ASC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM departments WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function add($name) {
        $this->db->query("INSERT INTO departments (department_name) VALUES (:name)");
        $this->db->bind(':name', $name);
        return $this->db->execute();
    }

    public function update($id, $name) {
        $this->db->query("UPDATE departments SET department_name = :name WHERE id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM departments WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
