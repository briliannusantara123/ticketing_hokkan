<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {
    protected $table = 'settings';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_value($key, $default = '') {
        $row = $this->db->get_where($this->table, array('setting_key' => $key))->row();
        return $row ? $row->setting_value : $default;
    }

    public function save_key($key, $value, $description = NULL) {
        $row = $this->db->get_where($this->table, array('setting_key' => $key))->row();
        if ($row) {
            $this->db->where('setting_key', $key);
            return $this->db->update($this->table, array('setting_value' => $value));
        } else {
            return $this->db->insert($this->table, array(
                'setting_key' => $key,
                'setting_value' => $value,
                'description' => $description
            ));
        }
    }
}
