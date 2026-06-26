<?php
class PositionModel extends Model {
    public function getAll() {
        $this->db->query("SELECT * FROM positions ORDER BY position_name ASC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM positions WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function add($name) {
        $this->db->query("INSERT INTO positions (position_name) VALUES (:name)");
        $this->db->bind(':name', $name);
        return $this->db->execute();
    }

    public function update($id, $name) {
        $this->db->query("UPDATE positions SET position_name = :name WHERE id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM positions WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
