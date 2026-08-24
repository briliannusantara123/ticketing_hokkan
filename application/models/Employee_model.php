<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model {
    protected $table = 'employees';

    public function get_all() {
        $this->db->select('employees.*, users.full_name, users.username, users.email, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id', 'inner');
        $this->db->join('departments', 'departments.id = employees.department_id', 'inner');
        $this->db->order_by('employees.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_IT() {
        $this->db->select('employees.*, users.full_name, users.username, users.email, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id', 'inner');
        $this->db->join('departments', 'departments.id = employees.department_id', 'inner');
        $this->db->where('role_id',2);
        $this->db->order_by('employees.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('employees.*, users.full_name, users.username, users.email, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id', 'inner');
        $this->db->join('departments', 'departments.id = employees.department_id', 'inner');
        $this->db->where('employees.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_user_id($user_id) {
        return $this->db->get_where($this->table, array('user_id' => $user_id))->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function update_by_user_id($user_id, $data) {
        $this->db->where('user_id', $user_id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
