<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Status_model extends CI_Model {
    protected $table = 'statuses';

    public function get_all() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get($this->table)->result();
    }

	public function get_header()
	{
		return $this->db
			->where('type', 'header')
            ->order_by('id', 'DESC')
			->get($this->table)
			->result();
	}

	public function get_lines()
	{
		return $this->db
			->where('type', 'lines')
            ->order_by('id', 'DESC')
			->get($this->table)
			->result();
	}

    public function get_by_id($id) {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    public function get_by_code($code) {
        return $this->db->get_where($this->table, array('code' => $code))->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
