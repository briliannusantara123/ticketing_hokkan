<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function get_all() {
        $this->db->select('users.*, roles.name as role_name, employees.nip, employees.position, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('roles', 'roles.id = users.role_id', 'left');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->join('departments', 'departments.id = employees.department_id', 'left');
        $this->db->order_by('users.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('users.*, roles.name as role_name, employees.nip, employees.position, employees.department_id, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('roles', 'roles.id = users.role_id', 'left');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->join('departments', 'departments.id = employees.department_id', 'left');
        $this->db->where('users.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_username($username) {
        $this->db->select('users.*, roles.name as role_name, employees.department_id, departments.name as department_name');
        $this->db->from($this->table);
        $this->db->join('roles', 'roles.id = users.role_id', 'left');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->join('departments', 'departments.id = employees.department_id', 'left');
        $this->db->where('users.username', $username);
        return $this->db->get()->row();
    }

    public function get_by_role($role_name) {
        $this->db->select('users.*, roles.name as role_name');
        $this->db->from($this->table);
        $this->db->join('roles', 'roles.id = users.role_id', 'inner');
        $this->db->where('roles.name', $role_name);
        $this->db->where('users.status', 'active');
        return $this->db->get()->result();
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
