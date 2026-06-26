<?php
class SettingModel extends Model {
    public function getValue($key, $default = '') {
        $this->db->query("SELECT setting_value FROM settings WHERE setting_key = :key");
        $this->db->bind(':key', $key);
        $row = $this->db->single();
        return $row ? $row['setting_value'] : $default;
    }

    public function getAllAsArray() {
        $this->db->query("SELECT * FROM settings");
        $rows = $this->db->resultSet();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function updateValue($key, $value) {
        $this->db->query("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) 
                          ON DUPLICATE KEY UPDATE setting_value = :value");
        $this->db->bind(':key', $key);
        $this->db->bind(':value', $value);
        return $this->db->execute();
    }
}
