<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testing_model extends CI_Model {
    protected $table = 'request_testing';

    public function get_by_request_id($request_id) {
        $this->db->select('request_testing.*, users.full_name as tester_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = request_testing.tester_id', 'left');
        $this->db->where('request_header_id', $request_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}
