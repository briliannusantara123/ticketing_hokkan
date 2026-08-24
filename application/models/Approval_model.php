<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval_model extends CI_Model {
    protected $table = 'request_approvals';

    public function get_by_request_id($request_id) {
        $this->db->select('request_approvals.*, users.full_name as approver_name, roles.name as approver_role');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = request_approvals.approver_id', 'left');
        $this->db->join('roles', 'roles.id = users.role_id', 'left');
        $this->db->where('request_id', $request_id);
        $this->db->order_by('request_approvals.id', 'DESC');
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
}
