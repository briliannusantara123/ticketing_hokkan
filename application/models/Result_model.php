<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Result_model extends CI_Model {
    protected $table = 'request_results';

    public function get_by_request_id($request_id) {
        $this->db->select('request_results.*, users.full_name as worker_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = request_results.worker_id', 'left');
        $this->db->where('request_id', $request_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}
